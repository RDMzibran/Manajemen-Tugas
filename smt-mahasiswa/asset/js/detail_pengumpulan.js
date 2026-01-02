document.querySelectorAll("tbody tr").forEach((row,i)=>{
    row.style.opacity=0;
    row.style.transform="translateY(8px)";
    setTimeout(()=>{
        row.style.transition=".35s ease";
        row.style.opacity=1;
        row.style.transform="translateY(0)";
    }, i*40);
});
