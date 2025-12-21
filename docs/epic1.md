Below are detailed **iterations** for **Epic 1: Local Environment and Project Scaffolding**. Each iteration is a small, shippable slice you can actually complete and check off.

***

## Iteration 1.1 – Base Ubuntu LAMP Stack Ready

Goal: Have a working local web + DB stack with PHP that can serve a simple PHP file.

- Install and update base packages (Apache, MySQL, PHP and extensions, unzip, git).  
- Enable and start Apache and MySQL services; confirm they start on boot.  
- Verify Apache by opening `http://localhost` and seeing the default page.  
- Verify PHP by creating a `phpinfo()` page under `/var/www/html` and loading it in the browser.  
- Record all commands and configuration choices in `docs/00-environment-setup.md` so this step is reproducible.

---

## Iteration 1.2 – Local WordPress Instance Created

Goal: Run a clean, dedicated WordPress instance at a known local URL.

- Create a new MySQL database and user (`cssinsights_local` / `cssuser`) with appropriate privileges.  
- Download and extract WordPress into `/var/www/html/cssinsights` (or similar project folder).  
- Configure file permissions and ownership so the web server can read/write safely without manual fixes.  
- Run the WordPress installer in the browser, creating a local admin account and setting basic options (site title, language, timezone).  
- Describe DB credentials, directory layout, and any non-default settings in `00-environment-setup.md`.

***

## Iteration 1.3 – Virtual Host and Pretty URLs

Goal: Make the local site accessible as `http://cssinsights.local` with clean permalinks.

- Define an Apache virtual host pointing `cssinsights.local` to `/var/www/html/cssinsights`.  
- Allow `.htaccess` overrides so WordPress can manage permalinks (enable `mod_rewrite` and `AllowOverride All`).  
- Add a `hosts` file entry mapping `cssinsights.local` to `127.0.0.1`.  
- In the WordPress admin, enable “Post name” or a similar clean permalink structure and test basic pages.  
- Document the vhost configuration block and `hosts` entry, including any troubleshooting notes, in `00-environment-setup.md`.

***

## Iteration 1.4 – Project Structure and Theme Skeleton

Goal: Establish a clear file and directory structure for theme code and documentation.

- Create the custom theme directory (`wp-content/themes/cssinsights-theme`) with minimal required files: `style.css`, `functions.php`, `index.php`, `header.php`, `footer.php`.  
- Add a valid theme header in `style.css` so WordPress recognizes and can activate the theme.  
- Activate the theme in the WordPress admin and confirm the site loads using this theme (even if visually empty).  
- Create a top-level project directory for documentation and version control (e.g. `~/projects/cssinsights`) and a `/docs` subfolder.  
- Outline the initial doc files (e.g. `00-environment-setup.md`, `02-theme-structure.md`) with headings describing what each will contain.

***

## Iteration 1.5 – Git Repository and Basic Workflow

Goal: Put the project under source control and define how changes will be tracked.

- Initialize a Git repository in your project root (or at minimum in the theme + docs directory).  
- Configure a `.gitignore` that excludes WordPress core, uploads, and transient/generated files, while tracking theme files and docs.  
- Make an initial commit containing:
  - Theme skeleton files.  
  - Docs folder with environment/setup notes and structure.  
- Define a simple branching strategy (e.g. main branch + feature branches per epic/iteration) and capture this in `docs/01-dev-workflow.md`.  
- Optionally configure a remote (GitHub, GitLab, etc.) and push the initial commit so your code and docs are backed up.

***

## Iteration 1.6 – Local WordPress Baseline Configuration

Goal: Align local WordPress settings with the expected production behavior and content style.

- Configure general settings: site title/subtitle appropriate for CSS exam, timezone (Pakistan), and date format.  
- Set the default home page behavior (initially blog or static page) in a way that does not conflict with future custom `front-page.php`.  
- Adjust discussion settings to reflect how you expect comments to work on lessons (moderation, notification preferences).  
- Set media settings (image sizes, cropping) to avoid unexpected behavior later in the theme.  
- Note all critical settings (with screenshots or bullet lists) in `00-environment-setup.md` or a new `02-wp-config-baseline.md`.

***

## Iteration 1.7 – Tooling and Editor Integration

Goal: Make daily development comfortable and consistent.

- Configure your code editor (e.g. VS Code) to open the theme and docs directories quickly (workspace or project file).  
- Add basic editor/workspace settings: PHP linting, markdown preview, default formatter for HTML/CSS/JS/PHP.  
- Optionally add a simple PHP code style or PSR-12 settings so theme code remains consistent.  
- Document recommended development tools and extensions (editor plugins, CLI tools) in a short section inside `01-dev-workflow.md`.

***

If you like this structure, the next step will be to do the same level of iteration detail for **Epic 2: Content Model and ACF Integration**.