export function scanForMissingAlt() {
    const images = [...document.querySelectorAll("img")];
    return images
        .filter(img => !img.hasAttribute("alt") || img.getAttribute("alt").trim() === "")
        .map(img => ({
            src: img.src,
            selector: img.outerHTML.substring(0, 80)
        }));
}

function luminance(r,g,b) {
    const a = [r,g,b].map(v => {
        v /= 255;
        return v <= 0.03928 ? v/12.92 : Math.pow((v+0.055)/1.055, 2.4);
    });
    return 0.2126*a[0] + 0.7152*a[1] + 0.0722*a[2];
}

function contrast(hex1, hex2){
    const c1 = hex1.match(/\w\w/g).map(x=>parseInt(x,16));
    const c2 = hex2.match(/\w\w/g).map(x=>parseInt(x,16));
    const L1 = luminance(...c1);
    const L2 = luminance(...c2);
    return (Math.max(L1, L2) + 0.05) / (Math.min(L1, L2) + 0.05);
}

export function scanContrast() {
    const nodes = [...document.querySelectorAll("*")];
    const low = [];

    nodes.forEach(node => {
        const style = window.getComputedStyle(node);
        const c = style.color;
        const bg = style.backgroundColor;

        if (!c || !bg || bg === "rgba(0, 0, 0, 0)") return;

        const cHex = rgbToHex(c);
        const bgHex = rgbToHex(bg);

        const ratio = contrast(cHex, bgHex);
        if (ratio < 4.5) {
            low.push({
                text: node.textContent.trim().slice(0, 40),
                ratio,
                selector: node.tagName
            });
        }
    });

    return low;
}
