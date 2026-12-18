#!/bin/sh
set -eu

if [ "${RENDER:-}" = "true" ]; then
    export SESSION_DRIVER=file
fi

exec sh /usr/local/bin/railway-start.sh "$@"
