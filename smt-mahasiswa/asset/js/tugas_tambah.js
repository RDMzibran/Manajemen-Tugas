document.addEventListener("DOMContentLoaded", () => {

    // animasi masuk per field
    document.querySelectorAll(".form-group").forEach((el,i)=>{
        el.style.opacity = 0;
        el.style.transform = "translateY(12px)";
        setTimeout(()=>{
            el.style.transition = ".4s ease";
            el.style.opacity = 1;
            el.style.transform = "translateY(0)";
        }, i * 90);
    });

    // efek file upload
    const fileInput = document.querySelector('input[type="file"]');
    if(fileInput){
        fileInput.addEventListener("change", ()=>{
            fileInput.style.borderColor = "#22c55e";
        });
    }

});
