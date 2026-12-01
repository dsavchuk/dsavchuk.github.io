# Dmytro Savchuk academic website

This is a static HTML/CSS/JavaScript reconstruction of the archived university website. It can be hosted on GitHub Pages, Cloudflare Pages/Workers Static Assets, Netlify, Vercel, or any ordinary static web host.

## Recommended deployment: GitHub Pages

1. Create a GitHub repository. For the cleanest personal URL, name it `YOURUSERNAME.github.io`.
2. Upload the **contents of this folder** to the repository root and commit them.
3. In GitHub: **Settings → Pages**. Choose deployment from the `main` branch and the repository root if prompted.
4. The site will be served over HTTPS. Client-side JavaScript works normally.
5. Optionally connect a custom domain in the Pages settings.

## Cloudflare

The folder is also suitable for Cloudflare static hosting. Upload the prebuilt files or connect the Git repository. No build command is needed.

## Notes about the old archive

The original archive included PHP used for random images, modified-date display, and old form handlers. The modern public pages do not depend on PHP. Historical PHP files are retained only as archive material.