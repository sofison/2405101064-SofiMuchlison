var data={
sd:["Sekolah Dasar (SD)","Di SD saya mulai belajar membaca, menulis, dan berhitung. Masa ini menjadi dasar kebiasaan belajar saya."],
mts:["Madrasah Tsanawiyah (MTs)","Di MTs saya belajar ilmu umum bersama ilmu agama, dan mulai mengenal komputer serta berorganisasi."],
man:["Madrasah Aliyah Negeri (MAN)","Di MAN saya memperdalam pelajaran dan mulai tertarik pada dunia teknologi, yang mengarahkan saya ke jurusan informatika."],
s1:["S1 Teknik Informatika","Saat ini saya kuliah di S1 Teknik Informatika, semester 5. Saya belajar pemrograman, basis data, dan pengembangan web."]
};
var box=document.getElementById("story"),tabs=document.querySelectorAll(".tabs button");
function show(k){
box.innerHTML="";
var h=document.createElement("h3");h.textContent=data[k][0];
var p=document.createElement("p");p.textContent="Kisah Sekolahku: "+data[k][1];
box.appendChild(h);box.appendChild(p);
tabs.forEach(function(b){b.setAttribute("aria-selected",b.dataset.k===k)});
}
tabs.forEach(function(b){b.addEventListener("click",function(){show(b.dataset.k)})});
show("sd");
