# donate

Christmas Donations Page: Chef Carl Joshua Ncube's Yumi meal packs for disadvantaged communities in Victoria Falls.
Live at https://www.carljoshuancube.live/donate

## What's here

| File | What it does |
|---|---|
| `index.html` | The whole mobile site: intro video, section pop-ups, donation drawer (WhatsApp pledge), donor wall, share picture with QR code, team login |
| `api.php` | Team login and saving of donors / total raised (needs PHP, which Namecheap hosting has) |
| `config.sample.php` | Default login (`donor` / `donor`). Public, so put your real password in `config.php` on the server instead |
| `data/donors.sample.json` | Starting donor list and total. The live list is saved as `data/donors.json` on the server |
| `data/.htaccess` | Keeps the data folder private |
| `images/` | Intro video, section photos, payment logos, QR code |
| `.cpanel.yml` | Lets Namecheap's cPanel copy the site to `public_html/donate` straight from this repo |

## Testing

- **Public test site:** turn on GitHub Pages (Settings > Pages > Deploy from branch `main`, folder `/`).
  Everything works there except the team login, because GitHub Pages can't run PHP. The login falls back to preview mode (any username and password, changes stay on your device).
- **Live site with login:** Namecheap, see below.

## Deploying to Namecheap

1. cPanel > **Git Version Control** > **Create** > clone `https://github.com/carljoshuancube/donate.git`.
2. Open it > **Pull or Deploy** > **Update from Remote**, then **Deploy HEAD Commit**.
3. Once, in File Manager: copy `public_html/donate/config.sample.php` to `config.php` and set your own username and password.

Deploying again never overwrites `config.php` or `data/donors.json`, so your password and donor list are safe.
