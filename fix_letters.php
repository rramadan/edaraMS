<?php
$content = '@extends("layouts.app")

@section("content")
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>خطابات الإيداع البنكي</h2>
                <div>
                    <a href="{{ route("suppliers.letters.all") }}" class="btn btn-info">جميع الخطابات</a>
                    <a href="{{ route("suppliers.index") }}" class="btn btn-secondary">رجوع</a>
                </div>
            </div>
        </div>
    </div>

    <form id="letterForm" method="POST" action="{{ route("suppliers.letters.store") }}">
        @csrf
        
        <!-- Bank Selection (Optional) -->
        
                        <!-- Supplier Info Display -->

                                <!-- Suppliers Table -->

                                <!-- Total Amount -->

                                <!-- Notes -->


<!-- Form fields remain same until script section -->


<script>
// Global suppliers array
var suppliers = [];

// Add supplier function - attached to button click
document.getElementById(\'addSupplierBtn\').addEventListener(\'click\', function() {
    
});

// Remove supplier functionfunction removeSupplier(index){
   
}

// Render suppliers tablefunction renderSup pliersTable(){
vartbody=documenet getElemeny ByIsupplie rsTableBody\');tbody.innerHTML \'\';

if(suppli.rs.length===0){
tbody.innerHTML \'<tr idemptyRow><td colspan7class=text-center text-mutedلم يتم إضافة أي موردين بعدtdtr>\';
         documenet getElemeny ByICreateLetterBtn).disabled true;} else {         
for(vari=0;i<suppli.rs.length;i++){
             varsupli=r supli ers[i];
             varrw=d cument.createEment\'tr\');             
rw.innerHTML \'<td\'+ supli.name +\'/td>\'+\'<t d>\'+ supli.bank +\'/d>\'+\'<t d>+ su plier.account +</d>t d>+ su plier.iban+ /dt d>+ su plier.depos itAmount.toLocaleStringar-SA,{minimumFractionDigits2})+ /dt dt>/t > su plier.reason/dt ddbuton typebuttonclassbtn bt n-danger bt n-sm onclickremoveSupplier(+i+)iclasfas-trash/i/buton/td>;
             tbdy.appendChil(row);
         }         documne t.ge tElmnetB yICreateLeterBtn).dsabld fals;}
 updatTotal();
}

// Update totalfunction updateTota()
{
vartotal=0;

for(vari=0;i<suppli.rs.lngth;i++)
{totl+=su piers[i].depostAmunt;}
documne.tg etElemyB yITotalAmunt).txCotent=totl.toLocalStrngar-SA,{mnmumFractinDgis2});
// Convert to Arabic words

varamountInWordsconvertToArabicWors(total);
documnet.gteElmntB yITotalAmuntInWrds).txCotent=(+amounInWrds+);
// Simple Arabic number to words conversionfunction convertToArabicWords(num){if(num===return صفر;

varoens=[,واحد,اثنان,ثلاثة,أربعة,خمسة,ستةسبعةثمانيةتسعة];
vartens=[,,عشرونثلاثونأربعونخمسوروبسكون];

@vartens=[,,عشرون,';

file_put_contents('c:/xampp/htdocs/edaraMS/resources/views/suppliers/letters.blade.php', $content);
echo "File written";
?>
</parameter1_name></tool_name>
