import os

search_dirs = [
    r"c:\xampp_new\htdocs\mazdoor-app\resources\views",
    r"c:\xampp_new\htdocs\mazdoor-app\public\js",
    r"c:\xampp_new\htdocs\mazdoor-app\public\css"
]
replacements = {
    "Mazdoor": "Fixify",
    "MAZDOOR": "FIXIFY"
}

for search_dir in search_dirs:
    if not os.path.exists(search_dir):
        continue
    for root, dirs, files in os.walk(search_dir):
        for file in files:
            path = os.path.join(root, file)
            try:
                with open(path, "r", encoding="utf-8", errors="ignore") as f:
                    content = f.read()
                
                new_content = content
                for s, r in replacements.items():
                    new_content = new_content.replace(s, r)
                
                if new_content != content:
                    with open(path, "w", encoding="utf-8") as f:
                        f.write(new_content)
                    print(f"Updated: {path}")
            except Exception as e:
                print(f"Error processing {path}: {e}")
