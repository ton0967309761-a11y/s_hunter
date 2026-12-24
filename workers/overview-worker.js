/**
 * Cloudflare Worker: Device-based Unique Overview Tracker (0-100 Engagement Index)
 * - Deduplicates 1 unique device per bucket/day using HttpOnly Cookie + SHA-256 hash
 * - Never exposes raw IP or "views" fields
 */
const BOT_UA_REGEX = /bot|crawler|spider|headless|curl|wget|python-requests|lighthouse/i;

async function sha256Hex(input) {
    const data = new TextEncoder().encode(input);
    const hashBuffer = await crypto.subtle.digest('SHA-256', data);
    return Array.from(new Uint8Array(hashBuffer)).map(b => b.toString(16).padStart(2, '0')).join('');
}

function parseCookies(cookieHeader) {
    const out = {};
    if (!cookieHeader) return out;
    for (const part of cookieHeader.split(';')) {
        const idx = part.indexOf('=');
        if (idx > 0) {
            out[part.slice(0, idx).trim()] = decodeURIComponent(part.slice(idx + 1).trim());
        }
    }
    return out;
}

function getDateKey(date = new Date()) {
    return `${date.getUTCFullYear()}-${String(date.getUTCMonth() + 1).padStart(2, '0')}-${String(date.getUTCDate()).padStart(2, '0')}`;
}

export default {
    async fetch(request, env) {
        const url = new URL(request.url);
        const origin = request.headers.get('Origin') || '';
        const ua = request.headers.get('User-Agent') || '';

        const corsHeaders = {
            'Access-Control-Allow-Origin': origin || 'https://toncakkapat.online',
            'Access-Control-Allow-Credentials': 'true',
            'Access-Control-Allow-Methods': 'GET, POST, OPTIONS',
            'Access-Control-Allow-Headers': 'Content-Type',
            'Content-Type': 'application/json; charset=utf-8'
        };

        if (request.method === 'OPTIONS') {
            return new Response(null, { status: 204, headers: corsHeaders });
        }

        if (BOT_UA_REGEX.test(ua)) {
            return new Response(JSON.stringify({ ignored: true }), { status: 200, headers: corsHeaders });
        }

        const cookies = parseCookies(request.headers.get('Cookie'));
        let deviceToken = cookies.device_token || '';
        let setCookieHeader = '';

        if (request.method === 'POST' && url.pathname === '/api/overview/track') {
            const body = await request.json().catch(() => ({}));
            if (!deviceToken) {
                deviceToken = body.deviceId || crypto.randomUUID();
                setCookieHeader = `device_token=${encodeURIComponent(deviceToken)}; Path=/; HttpOnly; SameSite=Lax; Secure; Max-Age=31536000`;
            }

            const salt = env.SECRET_SALT || 'toncakkapat_default_salt';
            const deviceHash = await sha256Hex(`${deviceToken}:${salt}`);
            const today = getDateKey();
            const bucket = String(body.bucketLabel || today).slice(0, 24);
            const dedupeKey = `visit:${today}:${bucket}:${deviceHash}`;

            if (env.OVERVIEW_KV) {
                const alreadySeen = await env.OVERVIEW_KV.get(dedupeKey);
                if (!alreadySeen) {
                    await env.OVERVIEW_KV.put(dedupeKey, '1', { expirationTtl: 86400 });
                    const countKey = `bucket_devices:${today}`;
                    const current = parseInt((await env.OVERVIEW_KV.get(countKey)) || '0', 10) || 0;
                    await env.OVERVIEW_KV.put(countKey, String(current + 1), { expirationTtl: 86400 * 370 });
                }
            }

            const headers = new Headers(corsHeaders);
            if (setCookieHeader) headers.set('Set-Cookie', setCookieHeader);
            return new Response(JSON.stringify({ ok: true }), { status: 200, headers });
        }

        if (request.method === 'GET' && url.pathname === '/api/overview') {
            const range = url.searchParams.get('range') || '7D';
            const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            const labels = [];
            const score = [];
            let totalActiveDevices = 0;

            const daysCount = range === '7D' ? 7 : range === '30D' ? 4 : range === '90D' ? 3 : 4;
            const today = new Date();

            for (let i = daysCount - 1; i >= 0; i--) {
                const d = new Date(today);
                d.setUTCDate(today.getUTCDate() - i);
                const key = `bucket_devices:${getDateKey(d)}`;
                const active = env.OVERVIEW_KV ? (parseInt((await env.OVERVIEW_KV.get(key)) || '0', 10) || 0) : 0;
                totalActiveDevices += active;
                labels.push(range === '7D' ? dayNames[d.getUTCDay()] : `P${daysCount - i}`);
                const engagement = Math.min(100, active * 15);
                score.push(engagement);
            }

            return new Response(JSON.stringify({
                labels,
                score,
                breakdown: {
                    activeDevices: totalActiveDevices,
                    gamesDelta: 1,
                    activitiesDelta: 0,
                    favoritesDelta: 0
                }
            }), { status: 200, headers: corsHeaders });
        }

        return new Response(JSON.stringify({ error: 'Not found' }), { status: 404, headers: corsHeaders });
    }
};
