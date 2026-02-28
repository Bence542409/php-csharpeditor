# php-csharpeditor
Simple C# Editor in PHP
<br />
<p>Built by me and ChatGPT.</p>
<p>The files are in Hungarian, but you can change it as you like.</p>
<p>The fileserver works with my <a href="">filemanager system</a>.</p>
<p>If PHP is not yet installed on your web server: <a href="https://www.php.net/downloads.php" target="_blank">https://www.php.net/downloads.php</a></p>
<br />
<p>index-csharp_editor.php --></p>
<ul>
    <li>determines if the project folder has any .cs files</li>
    <li>redirects to csharp-editor.php (if any .cs file is found)</li>
    <li>shows an error and redirects to the previous page (if no .cs files are found)</li>
</ul>
<p>csharp-editor.php --></p>
<ul>
    <li>lists all the .cs files in your project folder</li>
    <li>option to view, edit, save, copy and download the selected .cs file</li>
</ul>