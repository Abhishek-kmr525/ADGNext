#!/bin/zsh
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
OUT_DIR="$ROOT_DIR/output/video"
DECK_PATH="$OUT_DIR/adgnext-demo.key"
SILENT_VIDEO_PATH="$OUT_DIR/adgnext-demo-silent.m4v"
VOICE_PATH="$OUT_DIR/adgnext-demo-voice.aiff"
FINAL_VIDEO_PATH="$OUT_DIR/adgnext-demo.mp4"
CAPTIONS_PATH="$OUT_DIR/adgnext-demo.srt"

mkdir -p "$OUT_DIR"

cat >"$CAPTIONS_PATH" <<'EOF'
1
00:00:00,000 --> 00:00:06,000
Meet ADGNext ERP. A modern platform that helps businesses run from one intelligent system.

2
00:00:06,000 --> 00:00:12,000
It connects finance, HR, supply chain, manufacturing, and sales in one source of truth.

3
00:00:12,000 --> 00:00:18,000
From order to delivery, teams can track workflows across inventory, production, reporting, and control.

4
00:00:18,000 --> 00:00:24,000
Built for enterprises and multiple industries, ADGNext improves visibility, speed, and day to day coordination.

5
00:00:24,000 --> 00:00:30,000
See ADGNext in action and discover a smarter way to manage your business.
EOF

osascript "$ROOT_DIR/scripts/build_adgnext_demo.applescript" "$DECK_PATH" "$SILENT_VIDEO_PATH"

say -v Samantha -r 178 -o "$VOICE_PATH" "Meet ADGNext ERP. A modern platform that helps businesses run from one intelligent system. It connects finance, H R, supply chain, manufacturing, and sales in one source of truth. From order to delivery, teams can track workflows across inventory, production, reporting, and control. Built for enterprises and multiple industries, ADGNext improves visibility, speed, and day to day coordination. See ADGNext in action and discover a smarter way to manage your business."

ffmpeg -y -i "$SILENT_VIDEO_PATH" -i "$VOICE_PATH" -c:v copy -c:a aac -b:a 192k -shortest "$FINAL_VIDEO_PATH" >/tmp/adgnext-demo-ffmpeg.log 2>&1

printf 'Created:\n%s\n%s\n%s\n%s\n' "$FINAL_VIDEO_PATH" "$SILENT_VIDEO_PATH" "$VOICE_PATH" "$CAPTIONS_PATH"
