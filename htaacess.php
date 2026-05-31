# Deny access to sensitive files
<FilesMatch "^(users\.json|error\.log)$">
    Order Allow,Deny
    Deny from all
</FilesMatch>

# Enable rewrite engine (optional, for future URL routing)
RewriteEngine On