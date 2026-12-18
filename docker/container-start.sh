#!/bin/sh
set -eu

# This container runs on Render and Railway, where deployments may keep an
# older SESSION_DRIVER value in the service environment. Use local file
# sessions so startup does not depend on a sessions table being present.
export SESSION_DRIVER=file

exec sh /usr/local/bin/railway-start.sh "$@"
