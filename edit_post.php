<?php
include('model/categories/select_category.php');
include('model/posts/show_user.php');

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء منشور جديد</title>
    <!-- استخدام Lucide Icons للأيقونات -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary-color: #2563eb;
            --border-color: #e2e8f0;
            --bg-color: #f8fafc;
            --toolbar-bg: #ffffff;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 900px;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 1.5rem;
            color: #1e293b;
            margin-bottom: 1.5rem;
            text-align: right;
        }

        .input-group {
            margin-bottom: 1rem;
            display: flex;
            gap: 10px;
        }

        .input-group input[type="text"],
        .input-group select {
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 1rem;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }

        input[type="text"] {
            flex: 2;
        }

        select#post-category {
            flex: 1;
        }

        input[type="text"]:focus,
        select:focus {
            border-color: var(--primary-color);
        }

        /* تنسيق المحرر */
        .editor-container {
            border: 1px solid var(--border-color);
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .toolbar {
            background: var(--toolbar-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 8px;
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            align-items: center;
        }

        .toolbar-section {
            display: flex;
            align-items: center;
            gap: 2px;
            padding: 0 8px;
            border-left: 1px solid var(--border-color);
        }

        .toolbar-section:last-child {
            border-left: none;
        }

        .btn-tool {
            background: none;
            border: 1px solid transparent;
            padding: 6px;
            border-radius: 4px;
            cursor: pointer;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .btn-tool:hover {
            background-color: #f1f5f9;
            color: var(--primary-color);
        }

        .btn-tool.active {
            background-color: #e2e8f0;
            color: var(--primary-color);
        }

        .toolbar select {
            padding: 4px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            outline: none;
            color: #475569;
        }

        /* منطقة الكتابة */
        #editor {
            min-height: 400px;
            padding: 1rem;
            outline: none;
            background: white;
            font-size: 1.1rem;
            line-height: 1.6;
            overflow-y: auto;
            text-align: right;
        }

        #editor:empty:before {
            content: attr(data-placeholder);
            color: #94a3b8;
        }

        /* زر النشر */
        .footer {
            margin-top: 1.5rem;
            display: flex;
            justify-content: flex-start;
        }

        .btn-publish {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            padding: 10px 24px;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-publish:hover {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        /* تخصيص لبعض الأنماط داخل المحرر */
        #editor blockquote {
            border-right: 4px solid #cbd5e1;
            padding-right: 1rem;
            color: #64748b;
            margin: 1rem 0;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>إنشاء منشور جديد</h1>

        <!-- تم وضع العناصر داخل Form -->
        <form id="postForm" action="model/posts/update_post.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="post-id"  value="<?php echo $post['id']; ?>">
            <div class="input-group">
                <input type="text" name="title" id="post-title" placeholder="عنوان المنشور" value="<?php echo $post['title']; ?>">

                <select name="category_id" id="post-category" required>
                    <?php foreach ($select_cate as $category): ?>
                        <option value="<?php echo $category['id']; ?>" 
                        <?php if ($post['category_id'] == $category['id']) {
                           echo 'selected';
                        } ?>><?php echo $category['name']; ?></option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="editor-container">
                <!-- شريط الأدوات -->
                <div class="toolbar" id="toolbar">
                    <div class="toolbar-section">
                        <button type="button" class="btn-tool" onclick="execCmd('undo')" title="تراجع"><i data-lucide="undo-2"></i></button>
                        <button type="button" class="btn-tool" onclick="execCmd('redo')" title="إعادة"><i data-lucide="redo-2"></i></button>
                    </div>

                    <div class="toolbar-section">
                        <select onchange="execCmd('formatBlock', this.value); this.selectedIndex=0;">
                            <option value="" selected disabled>تنسيق الفقرة</option>
                            <option value="p">فقرة عادية</option>
                            <option value="h1">عنوان رئيسي 1</option>
                            <option value="h2">عنوان رئيسي 2</option>
                            <option value="h3">عنوان رئيسي 3</option>
                            <option value="blockquote">اقتباس</option>
                        </select>
                    </div>

                    <div class="toolbar-section">
                        <button type="button" class="btn-tool" onclick="execCmd('bold')" title="عريض"><i data-lucide="bold"></i></button>
                        <button type="button" class="btn-tool" onclick="execCmd('italic')" title="مائل"><i data-lucide="italic"></i></button>
                    </div>

                    <div class="toolbar-section">
                        <button type="button" class="btn-tool" onclick="promptLink()" title="إضافة رابط"><i data-lucide="link"></i></button>
                        <button type="button" name="image" class="btn-tool" onclick="triggerImage()" title="إضافة صورة"><i data-lucide="image"></i></button>
                        <button type="button" class="btn-tool" onclick="execCmd('insertTable')" title="جدول"><i data-lucide="table"></i></button>
                    </div>

                    <div class="toolbar-section">
                        <button type="button" class="btn-tool" onclick="execCmd('insertUnorderedList')" title="قائمة نقطية"><i data-lucide="list"></i></button>
                        <button type="button" class="btn-tool" onclick="execCmd('insertOrderedList')" title="قائمة رقمية"><i data-lucide="list-ordered"></i></button>
                    </div>

                    <div class="toolbar-section">
                        <button type="button" class="btn-tool" onclick="execCmd('justifyRight')" title="محاذاة لليمين"><i data-lucide="align-right"></i></button>
                        <button type="button" class="btn-tool" onclick="execCmd('justifyCenter')" title="توسيط"><i data-lucide="align-center"></i></button>
                        <button type="button" class="btn-tool" onclick="execCmd('justifyLeft')" title="محاذاة لليسار"><i data-lucide="align-left"></i></button>
                    </div>
                </div>

                <!-- منطقة المحرر -->
                <div id="editor" contenteditable="true" data-placeholder="اكتب محتوى منشورك هنا...">
                    "<?php echo $post['content']; ?>"
                </div>

                <!-- حقل مخفي لإرسال محتوى المحرر لقاعدة البيانات -->
                <input type="hidden" name="content" id="hiddenContent" value="<?php echo $post['content']; ?>">
            </div>

            <!-- مدخل الصور الفعلي الذي سيتم إرساله -->
            <input type="file" name="image" id="imageInput" style="display:none" accept="image/*" onchange="previewImage(this)">

            <div class="footer">
                <button type="submit" class="btn-publish">تعديل المقال</button>
            </div>
        </form>
    </div>

    <script>
        // تهيئة الأيقونات
        lucide.createIcons();

        const form = document.getElementById('postForm');
        const editor = document.getElementById('editor');
        const hiddenContent = document.getElementById('hiddenContent');

        // دالة تنفيذ الأوامر الأساسية للتنسيق
        function execCmd(command, value = null) {
            document.execCommand(command, false, value);
            editor.focus();
        }

        // إضافة رابط
        function promptLink() {
            const url = prompt("أدخل الرابط:");
            if (url) execCmd('createLink', url);
        }

        // تفعيل اختيار الصورة
        function triggerImage() {
            document.getElementById('imageInput').click();
        }

        // معاينة الصورة داخل المحرر عند اختيارها
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = `<img src="${e.target.result}" style="max-width:100%; border-radius:4px; margin: 10px 0;">`;
                    execCmd('insertHTML', img);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // معالجة إرسال النموذج
        form.addEventListener('submit', function(e) {
            // نقل محتوى المحرر (HTML) إلى الحقل المخفي قبل الإرسال
            hiddenContent.value = editor.innerHTML;

            if (!editor.innerText.trim() && !editor.querySelector('img')) {
                alert("يرجى كتابة محتوى للمقال");
                e.preventDefault();
                return;
            }

            // هنا سيتم إرسال الفورم بشكل طبيعي إلى الـ action المحدد
            console.log("جاري الإرسال...");
        });
    </script>

</body>

</html>