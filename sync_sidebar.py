import os
import re

dashboard_path = 'resources/views/teacher/dashboard.blade.php'
with open(dashboard_path, 'r', encoding='utf-8') as f:
    dashboard_content = f.read()

sidebar_match = re.search(r'<!-- SIDEBAR -->.*?</aside>', dashboard_content, re.DOTALL)
if not sidebar_match:
    print('Error')
    exit(1)
sidebar_html = sidebar_match.group(0)

# Remove the 'active' class from Dashboard in the template
sidebar_template = sidebar_html.replace('sidebar-item active', 'sidebar-item')

def set_active(html, route_href_or_id):
    # Find the li containing the route/id and add active
    pattern = r'(<li class="sidebar-item">)(\s*<a href="' + re.escape(route_href_or_id) + '")'
    html = re.sub(pattern, r'<li class="sidebar-item active">\2', html)
    return html

files_to_sync = {
    'attendance.blade.php': "{{ route('teacher.attendance') }}",
    'gallery.blade.php': "{{ route('teacher.gallery') }}",
    'progress-input.blade.php': '#perkembanganSubmenu',
    'progress.blade.php': '#perkembanganSubmenu',
    'reports.blade.php': '#perkembanganSubmenu'
}

for file, active_route in files_to_sync.items():
    path = os.path.join('resources/views/teacher', file)
    if os.path.exists(path):
        with open(path, 'r', encoding='utf-8') as f:
            content = f.read()
        
        # Replace sidebar
        new_content = re.sub(r'<!-- SIDEBAR -->.*?</aside>', sidebar_template, content, flags=re.DOTALL)
        
        # Set active item
        new_content = set_active(new_content, active_route)
        
        with open(path, 'w', encoding='utf-8') as f:
            f.write(new_content)
        print(f'Updated {file}')
