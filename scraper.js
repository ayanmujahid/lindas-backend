const puppeteer = require('puppeteer');

async function scrape(url) {

    const browser = await puppeteer.launch({
        headless: "new",
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();

    await page.setUserAgent(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120 Safari/537.36'
    );

    await page.goto(url, { waitUntil: 'networkidle2' });

    await page.waitForSelector('img.image__img', { timeout: 10000 });

    const images = await page.evaluate(() => {
        return Array.from(document.querySelectorAll('img.image__img'))
            .map(img => img.getAttribute('data-origin-src') || img.src)
            .filter(Boolean);
    });

    await browser.close();

    console.log(JSON.stringify(images));
}

const url = process.argv[2];

scrape(url);