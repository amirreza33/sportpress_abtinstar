// تنظیمات ادیتور
let quill = new Quill('#editor', {
    theme: 'snow',
    placeholder: 'متن خود را اینجا بنویسید...',
    modules: {
        toolbar: [
            [{ 'header': [1, 2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],        // فرمت متن
            ['blockquote', 'code-block'],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            [{ 'color': [] }, { 'background': [] }],          // رنگ
            [{ 'align': [] }],
            ['link'],                       // افزودن لینک و تصویر
            ['clean']                                         // پاک کردن فرمت
        ]
    }
});