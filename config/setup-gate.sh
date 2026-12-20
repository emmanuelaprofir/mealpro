#!/usr/bin/env bash
# Run from the VPS terminal. Never pass the password on the command line.
set -euo pipefail
cd "$(dirname "$0")"

IFS= read -r -s -p 'Nouveau mot de passe MealPro : ' password
printf '\n'
IFS= read -r -s -p 'Confirme le mot de passe : ' confirmation
printf '\n'
if [[ -z "$password" || "$password" != "$confirmation" ]]; then
    echo 'Mot de passe vide ou confirmation différente. Configuration inchangée.' >&2
    exit 1
fi

hash=$(printf '%s' "$password" | php -r '
    $password = stream_get_contents(STDIN);
    if (strlen($password) > 72) {
        fwrite(STDERR, "Mot de passe trop long (72 octets maximum).\n");
        exit(1);
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    if (!$hash) exit(1);
    echo var_export($hash, true);
')
unset password confirmation
printf '<?php return %s;\n' "$hash" > gate.local.php
echo 'Mot de passe MealPro configuré.'
