import apiFetch from '@wordpress/api-fetch';

document.addEventListener("DOMContentLoaded", () => {
    const btn = document.getElementById("wpa-start-scan");

    btn.addEventListener("click", async () => {
        btn.disabled = true;

        const res = await apiFetch({
            path: 'wpa-scanner/v1/scan',
            method: 'POST'
        });

        document.getElementById("wpa-results").textContent =
            JSON.stringify(res, null, 2);

        btn.disabled = false;
    });
});
