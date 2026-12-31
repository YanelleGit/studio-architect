# WordPress and Elementor version

The same website as a WordPress plugin. Every section is an Elementor widget, so a client can change text and pictures without touching code.

`yanelle-studio.zip` is the file to upload. Make it with `sh wordpress/build.sh`.

## Put it on a WordPress site

The site must allow plugins. A free WordPress.com site does not.

1. Plugins > Add New: install and activate **Elementor** (the free version is enough).
2. Plugins > Add New > Upload Plugin: choose `yanelle-studio.zip`, install, activate.
3. Settings > Yanelle Studio: press **Build the website**. This makes the Home, Privacy, Terms and Cookies pages and sets Home as the front page.
4. On the same screen, check the contact email.

## Change something

1. Pages > Home > **Edit with Elementor**.
2. Click a section, or pick it in the Structure panel.
3. Change the text or picture on the left, then press **Publish**.

The house walk needs landscape 16:9 pictures. The walk enters through the glass doors in the middle of the house photo, so a new house photo needs its doors in the same place, and the sketch must line up with the photo.

## Before handing it to a client

- Replace the sample projects, answers and the "design concept" wording with the client's own.
- Rewrite the legal pages for the client. They name Mianelle Tan as the person who runs the site, and they are drafts, not legal advice.
- Change the email in Settings > Yanelle Studio, and the portfolio links in the Contact and Footer sections.
- Upload the client's icon in Settings > General > Site Icon.
- To let the form send by itself, choose "Sends the message from this website", then send a test and check that it arrives.
- Give the client their own login with the Editor role, and keep the administrator login safe.
- Record the source and license of every picture in `CREDITS.md`.
