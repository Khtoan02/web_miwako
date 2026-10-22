const nodemailer = require('nodemailer');

const RATE_LIMIT_WINDOW_MS = 60 * 1000;
const MAX_REQUESTS_PER_WINDOW = 20;
const ipRequests = new Map();

function isRateLimited(ip) {
    const now = Date.now();
    const timestamps = ipRequests.get(ip) || [];
    const recent = timestamps.filter(ts => now - ts < RATE_LIMIT_WINDOW_MS);
    if (recent.length >= MAX_REQUESTS_PER_WINDOW) {
        ipRequests.set(ip, recent);
        return true;
    }
    recent.push(now);
    ipRequests.set(ip, recent);
    if (ipRequests.size > 2000) {
        for (const [k, v] of ipRequests.entries()) {
            if (!v.length || now - v[v.length - 1] > RATE_LIMIT_WINDOW_MS) {
                ipRequests.delete(k);
            }
        }
    }
    return false;
}

function isForbiddenHost(host) {
    const h = String(host || '').toLowerCase().trim();
    if (!h) return true;
    if (h === 'localhost' || h === '127.0.0.1' || h === '::1' || h === '0.0.0.0') return true;
    if (h.startsWith('10.') || h.startsWith('192.168.') || h.startsWith('169.254.')) return true;
    if (/^172\.(1[6-9]|2[0-9]|3[0-1])\./.test(h)) return true;
    if (h.includes('metadata.google.internal') || h.includes('169.254.169.254')) return true;
    return false;
}

function sanitizeHeader(val) {
    return String(val || '').replace(/[\r\n\x00-\x1F]/g, ' ').trim();
}

function isValidEmail(email) {
    return /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)+$/.test(String(email).trim());
}

module.exports = async function handler(req, res) {
    res.setHeader('Access-Control-Allow-Origin', '*');
    res.setHeader('Access-Control-Allow-Methods', 'POST, OPTIONS');
    res.setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, x-requested-with');
    res.setHeader('X-Content-Type-Options', 'nosniff');
    res.setHeader('X-Frame-Options', 'DENY');

    if (req.method === 'OPTIONS') {
        return res.status(200).end();
    }

    if (req.method !== 'POST') {
        return res.status(405).json({ success: false, error: 'Method Not Allowed' });
    }

    const clientIp = req.headers['x-forwarded-for'] || req.socket?.remoteAddress || '127.0.0.1';
    const primaryIp = String(clientIp).split(',')[0].trim();
    if (isRateLimited(primaryIp)) {
        return res.status(429).json({
            success: false,
            error: 'Quá nhiều yêu cầu gửi thư trong thời gian ngắn. Vui lòng thử lại sau 1 phút!',
            code: 'RATE_LIMITED'
        });
    }

    try {
        let body = req.body;
        if (typeof body === 'string') {
            try {
                body = JSON.parse(body);
            } catch (e) {
                return res.status(400).json({ success: false, error: 'Invalid JSON payload' });
            }
        }

        let { action, smtp, to, subject, html, text, from_name, from_email } = body || {};

        if ((!smtp || !smtp.user || !smtp.pass) && process.env.SMTP_USER && process.env.SMTP_PASS) {
            smtp = {
                host: smtp?.host || process.env.SMTP_HOST || 'smtp.gmail.com',
                port: Number(smtp?.port || process.env.SMTP_PORT) || 465,
                secure: smtp?.secure !== undefined ? smtp.secure : true,
                user: smtp?.user || process.env.SMTP_USER,
                pass: smtp?.pass || process.env.SMTP_PASS,
                from_name: smtp?.from_name || process.env.SMTP_FROM_NAME || 'Miwako Vietnam - Miwako Việt Nam',
                from_email: smtp?.from_email || process.env.SMTP_FROM_EMAIL || process.env.SMTP_USER
            };
            if (!to) {
                to = process.env.ADMIN_NOTIFY_EMAIL || process.env.SMTP_USER || 'Cskh.miwako@gmail.com';
            }
        }

        if (!smtp || !smtp.host || !smtp.user || !smtp.pass) {
            return res.status(400).json({
                success: false,
                error: 'Thiếu thông số cấu hình SMTP (host, username, password). Vui lòng cấu hình SMTP trong trang quản trị Admin.'
            });
        }

        const cleanHost = String(smtp.host || '').trim();
        if (isForbiddenHost(cleanHost)) {
            return res.status(403).json({
                success: false,
                error: 'Máy chủ SMTP không hợp lệ hoặc bị cấm vì lý do an toàn bảo mật (Anti-SSRF).'
            });
        }

        const port = Number(smtp.port) || 465;
        let secure = smtp.secure !== undefined ? Boolean(smtp.secure) : (port === 465);
        if (port === 465) secure = true;
        else if (port === 587 || port === 25) secure = false;

        const cleanUser = String(smtp.user || '').trim();
        const cleanPass = String(smtp.pass || '').replace(/\s+/g, '');

        const senderName = sanitizeHeader(from_name || smtp.from_name || smtp.fromName || 'Miwako Vietnam - Miwako Việt Nam');
        const rawSenderEmail = from_email || smtp.from_email || smtp.fromEmail || (isValidEmail(cleanUser) ? cleanUser : '');
        const senderEmail = sanitizeHeader(rawSenderEmail);

        if (!isValidEmail(senderEmail)) {
            return res.status(400).json({
                success: false,
                error: 'Email người gửi (fromEmail) không đúng định dạng email hợp lệ.'
            });
        }

        const transporter = nodemailer.createTransport({
            host: cleanHost,
            port: port,
            secure: secure,
            auth: { user: cleanUser, pass: cleanPass },
            tls: { rejectUnauthorized: false },
            connectionTimeout: 10000,
            greetingTimeout: 8000,
            socketTimeout: 15000
        });

        if (action === 'verify') {
            await transporter.verify();
            return res.status(200).json({
                success: true,
                message: `Kết nối máy chủ SMTP ${cleanHost}:${port} thành công với tài khoản ${cleanUser}!`
            });
        }

        if (!to) {
            return res.status(400).json({ success: false, error: 'Thiếu địa chỉ email người nhận (to)' });
        }

        const recipientList = Array.isArray(to) ? to : String(to).split(/[,;]/);
        const cleanRecipients = recipientList.map(r => sanitizeHeader(r)).filter(Boolean);
        if (cleanRecipients.length === 0 || cleanRecipients.length > 5) {
            return res.status(400).json({ success: false, error: 'Danh sách người nhận không hợp lệ (tối đa 5 người nhận).' });
        }
        for (const recipient of cleanRecipients) {
            if (!isValidEmail(recipient)) {
                return res.status(400).json({ success: false, error: `Địa chỉ email người nhận không hợp lệ: "${recipient}"` });
            }
        }

        const cleanSubject = sanitizeHeader(subject || 'Thông báo từ Website Miwako Vietnam - Miwako Việt Nam').substring(0, 200);
        const cleanText = String(text || '').substring(0, 200000);
        const cleanHtml = html ? String(html).substring(0, 200000) : cleanText.replace(/\n/g, '<br>');

        const info = await transporter.sendMail({
            from: `"${senderName}" <${senderEmail}>`,
            to: cleanRecipients.join(', '),
            subject: cleanSubject,
            text: cleanText,
            html: cleanHtml
        });

        return res.status(200).json({
            success: true,
            message: `Gửi email thành công tới ${cleanRecipients.join(', ')}`,
            messageId: info.messageId,
            response: info.response
        });
    } catch (err) {
        return res.status(500).json({
            success: false,
            error: err.message || 'Lỗi kết nối SMTP',
            code: err.code
        });
    }
};
