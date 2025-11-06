<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frame Layout - Page 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h1>Soal Essay: Document Object Model</h1>

      <div> 
         <img id="img1" src="images\flo1.jpg">
         <img id="img2" src="images\flo2.jpg">
         <img id="img3" src="images/flo3.jpg">
      </div>

      <div>
         <p id="text1">
            Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
         </p>
      </div>

      <form action="#">
         <input type="button" id="bccol" value="Change Text Color">
         <button type="button" id="bgBtn">Change Background Color</button>
      </form>

      <div id="basket" style="border-style:solid; margin-top:10px; padding:10px;">
         <p id="basketstat">The flower basket currently contains 0 flowers.</p>
      </div>

      
      <script>
         const text1 = document.getElementById("text1");
         const body = document.getElementById("bd");
         const textButton = document.getElementById("bccol");
         const bgButton = document.getElementById("bgBtn");
         const basket = document.getElementById("basket");
         const basketStat = document.getElementById("basketstat");

         let flowerCount = 0;

        
         textButton.onclick = function() {
            let color = prompt("Pilih warna teks (red, green, blue):");
            color = color.toLowerCase();
            if (["red", "green", "blue"].includes(color)) {
               text1.style.color = color;
            } else {
               alert("Warna tidak tersedia! Gunakan: red, green, atau blue.");
            }
         };

       
         bgButton.onclick = function() {
            let color = prompt("Pilih warna background (yellow, pink, green):");
            color = color.toLowerCase();
            if (["yellow", "pink", "green"].includes(color)) {
               body.style.backgroundColor = color;
            } else {
               alert("Warna tidak tersedia! Gunakan: yellow, pink, atau green.");
            }
         };

         
         function addFlower(img) {
            const clone = img.cloneNode();
            clone.style.width = "100px";
            clone.style.margin = "5px";
            clone.onclick = function() {
               basket.removeChild(clone);
               flowerCount--;
               updateBasketText();
            };
            basket.appendChild(clone);
            flowerCount++;
            updateBasketText();
         }        
         function updateBasketText() {
            basketStat.textContent = `The flower basket currently contains ${flowerCount} flowers.`;
         }
         document.getElementById("img1").onclick = function() { addFlower(this); };
         document.getElementById("img2").onclick = function() { addFlower(this); };
         document.getElementById("img3").onclick = function() { addFlower(this); };
      </script>

<div class="d-flex justify-content-between align-items-center mt-4">
    <a href="{{ route('page1') }}" class="btn btn-outline-secondary px-4">← Previous</a>
    <a href="#" class="btn btn-warning text-white px-4 disabled">Next →</a>
</div>

</body>
</html>
