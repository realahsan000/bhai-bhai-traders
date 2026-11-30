import urllib.request
import json
import re

headers = {
    'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
}

def fetch(url):
    req = urllib.request.Request(url, headers=headers)
    try:
        with urllib.request.urlopen(req, timeout=10) as response:
            return response.read().decode('utf-8', errors='ignore')
    except Exception as e:
        print(f"Error fetching {url}: {e}")
        return None

# 1. Fetch homepage
print("Fetching qaisarpaints.com ...")
html = fetch("https://qaisarpaints.com")

if html:
    print(f"Length of html: {len(html)}")
    # Find all JS bundle links
    scripts = re.findall(r'src=["\']([^"\']+\.js[^"\']*)["\']', html)
    print("Scripts found:", scripts)

    # Search for raw materials in html
    matches = re.findall(r'.{0,50}raw.{0,50}', html, re.IGNORECASE)
    print("Raw matches in home:", matches[:10])

# Let's inspect scripts to find brand catalog data
for s in scripts:
    if not s.startswith('http'):
        if s.startswith('/'):
            s = 'https://qaisarpaints.com' + s
        else:
            s = 'https://qaisarpaints.com/' + s
    print("Checking script:", s)
    js = fetch(s)
    if js:
        if 'raw' in js.lower() or 'material' in js.lower():
            print(f"Found 'raw/material' in {s}!")
            raw_snippets = re.findall(r'.{0,100}(?:raw[-_ ]?material|raw_materials).{0,100}', js, re.IGNORECASE)
            for snippet in raw_snippets[:10]:
                print("   Snippet:", snippet)
