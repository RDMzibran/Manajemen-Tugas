document.addEventListener("DOMContentLoaded", () => {

    // animasi stagger
    document.querySelectorAll(".form-group").forEach((el,i)=>{
        el.style.opacity = 0;
        el.style.transform = "translateY(10px)";
        setTimeout(()=>{
            el.style.transition = ".4s ease";
            el.style.opacity = 1;
            el.style.transform = "translateY(0)";
        }, i * 80);
    });

    // preview file upload
    const fileInput = document.querySelector('input[type="file"]');
    if(fileInput){
        fileInput.addEventListener("change", ()=>{
            if(fileInput.files.length){
                fileInput.style.borderColor = "#22c55e";
            }
        });
    }

    // load tugas berdasarkan matkul
    const matkul = document.getElementById("matkul");
    const tugas  = document.getElementById("tugas");

    matkul.addEventListener("change", function(){
        const id = this.value;

        tugas.innerHTML = '<option>Loading...</option>';

        if(id === ""){
            tugas.innerHTML = '<option value="">-- Pilih Tugas --</option>';
            return;
        }

        fetch("ambil_tugas.php?matkul_id=" + id)
            .then(res => res.text())
            .then(html => {
                tugas.innerHTML = html;
            })
            .catch(() => {
                tugas.innerHTML = '<option>Error load tugas</option>';
            });
    });

});
