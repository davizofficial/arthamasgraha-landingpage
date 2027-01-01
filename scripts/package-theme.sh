#!/usr/bin/env bash
# =============================================================================
# Package WordPress Custom Theme: arthamasgraha-group.zip
# Ready for 1-click upload via WordPress Admin -> Appearance -> Themes -> Add New
# =============================================================================
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
DIST_DIR="${ROOT_DIR}/dist"
OUT_ZIP="${DIST_DIR}/arthamasgraha-group.zip"

mkdir -p "${DIST_DIR}"
rm -f "${OUT_ZIP}"

cd "${ROOT_DIR}/theme"

if command -v zip >/dev/null 2>&1; then
    zip -rq "${OUT_ZIP}" arthamasgraha-group -x "*.DS_Store" "arthamasgraha-group/assets/images/background.jpeg" "arthamasgraha-group/assets/images/logo.gif"
elif command -v php >/dev/null 2>&1; then
    php -r '
    $zip = new ZipArchive();
    $out = $argv[1];
    if ($zip->open($out, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        fwrite(STDERR, "Failed to create zip\n");
        exit(1);
    }
    $dir = "arthamasgraha-group";
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $file) {
        $path = str_replace("\\", "/", $file->getPathname());
        $zip->addFile($file->getPathname(), $path);
    }
    $zip->close();
    ' "${OUT_ZIP}"
else
    echo "ERROR: zip atau php ZipArchive tidak ditemukan." >&2
    exit 1
fi

echo "Paket tema berhasil dibuat: ${OUT_ZIP}"
