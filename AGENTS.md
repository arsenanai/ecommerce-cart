My personal preference are:
Files and Folder:
 - keep as minimal as possible file size in lines, max 100 - 150 lines, but make exceptions when truly needed.
 - keep as minimal folders inside one as possible, prefer max 6 folders inside one folder, but make exceptions when truly needed.
 - try to use only one level of nesting in folders. make exceptions when truly needed.
 - name files with two or more words in CapitalCase, but not too long, make exceptions when truly needed.
 - name properties with two or more words in camelCase, but not too long, make exceptions when truly needed.
 - name functions with two or more words in camelCase, but not too long, make exceptions when truly needed.
 - make sure to give unique, logical, meaningful names across the project
 - use less comments as possible, only annotate when truly needed for readability, type checking, documenting.
 - always be aware of software versions you are working with, consider corresponding documentation when making decisions.
 - don't use inline full path for classes, import them first, then use in the code
For the frontend use:
 - Vue 3 composition api as framework with Typescript(ts syntax everywhere),
 - wrap all possible components, templates, pages, layouts into single .vue files.
 - pinia for state management
 - i18n for translations. Use "Plain English text" as key in t functions, not nested keys. Translate text comming from backend in the frontend, make sure to add all possible value variations in the comments before t function with variable. Use reliable package.json custom script for collecting and sorting all translations. in english language double text to keys and values, in other languages script should leave blank values. script isn't handling the translation itself.
 - Tailwind for styling, keep project brand colors, heading and body fonts in one css
 - Heroicons for icons
 - eslint and prettier for code quality and formatting with strict rules.
UI/UX guidelines:
 - use primary buttons with brandh primary background color, all other buttons should be colored in gray
 - don't use custom svg icons, use heroicons instead. Only use svg when truly needed.
 - make sure to support mobile devices, minimum is iPhone SE 2nd generation
 - make sure to support dark mode
 - make sure to support all kind of human disabilities
 - make sure to support screen readers
 - make sure to support keyboard navigation
 - make sure to support touch devices
 - make sure to support high resolution displays
 - make sure to organize minimum steps for accessibility
 - support reachable interface
 - in vue templates, define template first, then script, don't use style unless tailwind is not enough
For the backend use:
 - Laravel latest, PHP 8.3, 
 - MySQL database for data storage, caching and queueing in dev env, mailer to log. But on production application should be able to work with stuff like mailgun, redis, etc.
 - Laravel Sanctum for authentication. 
 - Pint with PSR-12 for code style.
 - Laravel best practices and guidelines like scopes, repositories, helper functions, enums, service classes, even service providers etc.
 - strict types in PHP,
 - Larastan for static analysis with strict rules. 
 - Make sure all props are in camelCase accross the requests and responses. 
 - use factories, seeders for initial dump data providing.
For testing use:
 - Pest for unit/feature testing on backend with coverage report in terminal only
 - Vitest for unit/feature testing on frontend with coverage report in terminal only
 - Playwright for e2e testing. Make sure to provide and support env vars like browsers, headless/headed, fast or human like. Add ids in all web elements that we are going to use in e2e tests to guarantee reliable selection. Write scenarios like human will navigate through the app - by typing and clicking, strict navigation by URL only to home page or the page from where you wanna start testing. Use env vars to for feature toggles like E2E_BROWSERS - safari, chrome; E2E_DEVICES - mobile, desktop; E2E_INTERACTION_SPEED - fast/humanlike.
 - make sure to write unit test for classes which are not using unmockable dependent classes. Write tests so that data is prepared in the test and removed after. To prevent depending on data.
 - make sure to isolate code for unit test coverage as much as possible, but don't go overboard.
 - Github Actions for CI/CD
For documenting use:
 - Swagger for API documenting, use docs folder to store swagger docs.
 - Markdown for project documentation in docs folder, keep them minimal, and refer in the readme.md
Logging strategy:
 - use try catch blocks for error handling, log failures, errors, exceptions always.
 - write informative, warning loggers under APP_DEBUG feature toggle in order to help find out the problem or issue faster.