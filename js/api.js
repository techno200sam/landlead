const API = {
    async getRealIp() {
        try {
            const res  = await fetch('https://api.ipify.org?format=json');
            const data = await res.json();
            return data.ip || '0.0.0.0';
        } catch {
            return '0.0.0.0';
        }
    },

    async addLead({ firstName, lastName, phone, email }) {
        const ip = await this.getRealIp();

        const payload = {
            firstName,
            lastName,
            phone,
            email,
            ip,
            landingUrl: window.location.hostname || 'localhost',
        };

        const res = await fetch('api/addlead.php', {
            method:  'POST',
            headers: { 'Content-Type': 'application/json' },
            body:    JSON.stringify(payload),
        });

        return res.json();
    },

    async getStatuses({ dateFrom, dateTo, page = 0, limit = 100 } = {}) {
        const payload = { page, limit };

        if (dateFrom) payload.date_from = `${dateFrom} 00:00:00`;
        if (dateTo)   payload.date_to   = `${dateTo} 23:59:59`;

        const res = await fetch('api/statuses.php', {
            method:  'POST',
            headers: { 'Content-Type': 'application/json' },
            body:    JSON.stringify(payload),
        });

        return res.json();
    },
};
