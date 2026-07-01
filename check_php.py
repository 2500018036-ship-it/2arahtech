import re

def extract_php(filepath):
    try:
        with open(filepath, 'r', encoding='utf-8') as f:
            content = f.read()
            matches = re.findall(r'<\?php(.*?)\?>|<\?=(.*?)\?>', content, re.DOTALL)
            results = []
            for m in matches:
                # m is a tuple (php_block, echo_block)
                if m[0]: results.append(m[0].strip())
                if m[1]: results.append('ECHO: ' + m[1].strip())
            return results
    except Exception as e:
        return str(e)

home_php = extract_php(r'c:\xampp\htdocs\portfolio_update\application\views\home_backup.php')
# print just a sample of the echoes to find potentially missed variables
with open(r'c:\xampp\htdocs\portfolio_update\scratch_output.txt', 'w', encoding='utf-8') as f:
    for line in home_php:
        if 'ECHO' in line or '$' in line:
            f.write(line + '\n')
