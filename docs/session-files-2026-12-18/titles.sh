cd ~/domains/test.wugweb.com/public_html
wp post list --post_type=post,case_study --post_status=publish --field=ID --format=ids | tr ' ' '\n' > /tmp/ids.txt
while read id; do u=$(wp post url $id 2>/dev/null); t=$(curl -s "$u?t=$RANDOM" | python3 -c "import sys,re,html;m=re.search(r'<title[^>]*>(.*?)</title>',sys.stdin.read(),re.S);print(html.unescape(m.group(1)).strip() if m else '')"); ty=$(wp post get $id --field=post_type); echo "$ty|$id|${#t}|$t"; done < /tmp/ids.txt
