# Updating OKAPI on opencaching.de

OKAPI (the API apps like c:geo use) is not part of this repository. Composer installs it from
[opencaching/okapi](https://github.com/opencaching/okapi) into `htdocs/vendor/opencaching/okapi`.
This document says exactly how a new OKAPI version gets to opencaching.de.

## The rules

1. **opencaching.de runs an OKAPI release, never "whatever master is today".** A release is a commit
   on opencaching/okapi `master` that the OKAPI maintainers have published as a release, with its
   notes: what changed, database migrations (if any), how it was tested (OCDE and OCPL test
   installations). Releases are listed at https://github.com/opencaching/okapi/releases.
2. **`htdocs/composer.json` pins OKAPI to the release commit**, as
   `"opencaching/okapi": "dev-master#<full commit id>"`. With this pin, a general `composer update`
   (dependabot, security updates) leaves OKAPI where it is. OKAPI changes only through rule 3.
3. **To change the installed version of OKAPI, create a pull request with a single commit**,
   titled `OKAPI: pin release <short commit id>`. It changes `htdocs/composer.json` and
   `htdocs/composer.lock` and nothing else, and links the release notes.
4. **The OKAPI maintainers review that pull request** before it is merged.
5. **Nothing else is edited by hand.** OKAPI reads the installed commit from Composer itself; there
   is no version file to keep in step (`htdocs/okapi/meta.php` is gone).

## Changing the installed version (rule 3)

From a branch of the target branch (usually `development`), in `htdocs/`:

```bash
# 1. pin the release commit (full 40-character id from the release notes)
#    in htdocs/composer.json:  "opencaching/okapi": "dev-master#<commit>"

# 2. let Composer write the lock for OKAPI only (nothing is installed)
composer update opencaching/okapi --no-install --no-scripts

# 3. check: only OKAPI moved
git diff --stat                                   # htdocs/composer.json + htdocs/composer.lock only
git diff composer.lock | grep '"reference"'       # the old and the new OKAPI commit, nothing else
```

Never edit `composer.lock` by hand. Use a current Composer 2 (older ones rewrite unrelated parts of
the lock). Without a local PHP: `docker run --rm -v "$PWD":/app -w /app composer:2 composer ...`.

## Deploying

The same three steps on the test system first, then on production (after `development` has been
merged into `stable`):

```bash
cd htdocs && composer install --no-interaction --optimize-autoloader   # installs exactly the locked OKAPI
cd .. && php bin/okapi-update.php                                      # OKAPI's database migrations, if any
```

`testserver_update.sh` already runs both. Then check that the installation runs the release:

```bash
curl -s https://<site>/okapi/services/apisrv/installation   # "okapi_git_revision" = the release commit
curl -s -o /dev/null -w '%{http_code}\n' https://<site>/okapi/introduction.html   # 200
```

The OKAPI repository has a read-only regression suite for a deeper check:
`node tests/run.mjs --target <site> --expect-revision <commit>` (see `tests/README.md` there).

## Rollback

Revert the pin pull request (both files go back to the previous release) and run
`composer install` again. Nothing needs to be undone in the database unless the release notes list a
database migration; then they also say how to roll it back.

## Who to tell

OKAPI errors are mailed to the addresses in `ADMINS` in `htdocs/okapi_settings.php`. The OKAPI
maintainers are on that list, so they see problems with a release right away.
