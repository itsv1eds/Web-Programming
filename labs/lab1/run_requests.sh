#!/bin/zsh
# Лабораторная работа №1: HTTP-запросы к JSONPlaceholder.
set -u

BASE='https://jsonplaceholder.typicode.com'
TEMP_DIR="${TMPDIR:-/tmp}/opolev_lr1_http"
mkdir -p "$TEMP_DIR"

show_request() {
  local title="$1"
  shift
  local headers="$TEMP_DIR/headers.txt"
  local body="$TEMP_DIR/body.txt"

  printf '\n============================================================\n'
  printf '%s\n' "$title"
  printf '%s\n' "Команда: curl $*"
  printf '%s\n' '------------------------------------------------------------'
  curl --silent --show-error --max-time 30 -D "$headers" -o "$body" "$@"
  sed -n '1,12p' "$headers"
  printf '\nТело ответа (начало):\n'
  head -c 900 "$body"
  printf '\n'
}

show_request '1. GET /posts — список постов' "$BASE/posts"
show_request '2. GET /posts/1 — один пост' "$BASE/posts/1"
show_request '3. POST /posts — создание тестового поста' \
  -X POST "$BASE/posts" \
  -H 'Content-Type: application/json; charset=UTF-8' \
  --data '{"title":"Моя лабораторная работа","body":"Текст поста","userId":1}'
show_request '4. DELETE /posts/1 — удаление тестового поста' -X DELETE "$BASE/posts/1"

printf '\n============================================================\n'
printf '%s\n' '5. curl -i /users/1 — заголовки и JSON-пользователь'
printf '%s\n' "Команда: curl -i $BASE/users/1"
curl --silent --show-error --max-time 30 -i "$BASE/users/1"
