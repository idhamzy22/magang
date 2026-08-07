#!/usr/bin/env python3
import re

files = ['Group.vue', 'Device.vue', 'Layout.vue', 'User.vue']

for filename in files:
    print(f"\n🔧 Processing {filename}...")
    
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Cek apakah sudah punya wrapper
    if 'page-root-wrapper' in content or 'setting-page-wrapper' in content:
        print(f"   ✅ Already fixed, skipping...")
        continue
    
    # Extract template section
    template_pattern = r'(<template>\s*)(.*?)(\s*</template>)'
    match = re.search(template_pattern, content, re.DOTALL)
    
    if not match:
        print(f"   ❌ No template found!")
        continue
    
    opening = match.group(1)
    template_content = match.group(2)
    closing = match.group(3)
    
    # New wrapped template
    new_template = f'''{opening}
  <div class="page-root-wrapper">

{template_content}

  </div>
{closing}'''
    
    # Replace old template
    new_content = re.sub(template_pattern, new_template, content, flags=re.DOTALL)
    
    # Write back
    with open(filename, 'w', encoding='utf-8') as f:
        f.write(new_content)
    
    print(f"   ✅ Fixed!")

print("\n✅ All done! Restart dev server: pnpm dev\n")
