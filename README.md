# Learning in the D

Top-level site for Saturdays in the D. The public pages take their colors, type, and copy from [learninginthed.com](https://www.learninginthed.com/). Courses, sign-in, and the catalog run on Tsugi, the same way [koseu-site](https://github.com/learnxp/koseu-site) does.

## Local setup (MAMP)

Tsugi is checked out in `tsugi/` (gitignored) and `tsugi/config.php` is already pointed at this folder:

- Site: http://localhost:8888/litd/
- Catalog: http://localhost:8888/litd/tsugi/catalog
- Admin: http://localhost:8888/litd/tsugi/admin

Database `litd` on MAMP MySQL (`127.0.0.1:8889`, user `ltiuser`). Create the tables from the admin console with **Upgrade Database**, or from the shell:

    cd tsugi
    php admin/upgrade.php

Google sign-in uses the same client as the local Koseu site. Add this authorized redirect URI if login bounces:

    http://localhost:8888/litd/tsugi/login.php

Public identity, theme, and catalog flags live in `tsugi_settings.php`. Passwords stay in `tsugi/config.php`.

## Pages

| Path | What it is |
| --- | --- |
| `/` | Homepage in the Saturdays in the D look, plus published catalog courses |
| `/about`, `/youth`, `/workshops`, `/sponsors` | Program pages |
| `/certificate` | Certificate courses, listed from the Tsugi catalog |
| `/tsugi/catalog` | The catalog itself (enrolled / other courses) |
| `/privacy` | Privacy notice |

Publish a course in Tsugi admin and it shows up on the homepage and on Certificate Courses.
