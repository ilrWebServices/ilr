branch := `git branch --show-current`

default:
    @just --list

sync-prod:
    #!/usr/bin/env zsh
    source ~/.zshrc
    time composer run sync-prod
    drush uli --browser="open -a 'Firefox Developer Edition'"
    mariadb-dump ilr > /tmp/ilr_{{ datetime('%Y-%m-%d-%H:%M') }}.sql
    time composer run sync-update

snapshot:
    mariadb-dump ilr > /tmp/ilr_{{branch}}_{{ datetime('%Y-%m-%d-%H:%M') }}.sql

restore-snapshot snapshot_file:
    #!/usr/bin/env zsh
    source ~/.zshrc
    drush sql:drop -y && mariadb ilr < {{snapshot_file}}

mud module_name:
    test -z "$(git status --porcelain)"
    composer upgrade "drupal/{{module_name}}" --with-all-dependencies
    vendor/bin/drush updb -y
    vendor/bin/drush cex -y
    git ci -am "Upgrade {{module_name}} with dependencies"
