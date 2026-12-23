# donate

Christmas Donations Page: Chef Carl Joshua Ncube's Yumi meal packs for disadvantaged communities in Victoria Falls.
Live at https://www.carljoshuancube.live/donate

## What's here

| File | What it does |
|---|---|
| `index.html` | The whole mobile site: intro video, section pop-ups, donation drawer (WhatsApp pledge), donor wall, share picture with QR code, and a hidden donor editor |
| `api.php` | Saves donors and the total raised (needs PHP, which Namecheap hosting has). Only your private edit link can save; each save keeps a backup in `data/backups/` |
| `config.sample.php` | Template for `config.php`, which holds your private edit key on the server only |
| `data/donors.sample.json` | Starting donor list and total. The live list is saved as `data/donors.json` on the server |
| `data/.htaccess` | Keeps the data folder private |
| `images/` | Intro video, section photos, payment logos, QR code |
| `.cpanel.yml` | Lets Namecheap's cPanel copy the site to `public_html/donate` straight from this repo |

## Testing

- **Public test site:** turn on GitHub Pages (Settings > Pages > Deploy from branch `main`, folder `/`).
  Everything works there, but GitHub Pages can't run PHP, so donor edits made on the page stay on your own device.
- **Live site where edits save for everyone:** Namecheap, see below.

## Deploying to Namecheap

1. cPanel > **Git Version Control** > **Create** > clone `https://github.com/carljoshuancube/donate.git`.
2. Open it > **Pull or Deploy** > **Update from Remote**, then **Deploy HEAD Commit**.
3. Once, in File Manager: copy `config.sample.php` to `config.php` and replace `change-me` with a long random key (letters and numbers).

Deploying again never overwrites `config.php`, `data/donors.json` or `data/backups/`.

## Updating donors

There is no button or login on the site. Open your private link on your phone and bookmark it:

`https://www.carljoshuancube.live/donate/#edit-YOURKEY`

The editor opens straight away, and the key disappears from the address bar. Anyone without the key can't save. If the link ever leaks, change the key in `config.php` and the old link stops working.

## Undoing a change

Open `public_html/donate/data/backups/` in File Manager, pick the last good file and copy it over `data/donors.json`.
