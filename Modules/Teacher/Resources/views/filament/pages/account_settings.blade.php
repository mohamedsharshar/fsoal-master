<x-filament-panels::page>

  <div class="bg-gray-50 font-sans">
    <div
      class="max-w-6xl mx-auto my-10 bg-white rounded-2xl shadow-lg overflow-hidden"
    >
      <!-- tabs -->
      <div class="flex bg-green-50 gap-3 rounded-t-2xl p-3">
        <button
          class="tab-btn w-1/3 text-sm font-medium px-4 py-3 rounded-md bg-white outline-none shadow-sm border border-green-100 focus:outline-none transition-all"
          onclick="showTab('tab1', this)"
        >
          المعلومات الأساسية
        </button>
        <button
          class="tab-btn w-1/3 text-sm font-medium px-6 py-3 rounded-md text-gray-600 outline-none  hover:bg-white focus:outline-none transition-all"
          onclick="showTab('tab2', this)"
        >
          الصور والفيديوهات
        </button>
        <button
          class="tab-btn w-1/3 text-sm font-medium px-6 py-3 rounded-md text-gray-600 outline-none hover:bg-white focus:outline-none transition-all"
          onclick="showTab('tab3', this)"
        >
          اللغة
        </button>
      </div>

      <!-- المحتوى -->
      <div id="tab1" class="tab-content p-8">

          <!--  كارد معلومات الحساب -->
        <div class="bg-gray-50 border border-gray-200 rounded-xl p-5">
          <h3 class="text-lg font-semibold text-gray-800 mb-3">معلومات الحساب</h3>
          <p class="text-sm text-gray-600 mb-2">
            البريد الإلكتروني:
            <span class="font-medium text-gray-800">ahmedmahmodob@gmail.com</span>
          </p>
          <p class="text-sm text-gray-600">
            حالة البريد:
            <span class="text-green-600 font-medium">تم التحقق </span>
          </p>
        </div>

      

        <!-- <h2 class="text-xl font-semibold text-gray-800 mb-6">
          معلومات الحساب
        </h2> -->

        <form class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- الاسم -->
          <div>
            <label class="block text-md text-black mb-2">الاسم الأول</label>
            <input
              type="text"
              required
              placeholder="اكتب اسمك "
              class="w-full px-4 py-2 border border-gray-300 focus:ring-violet-400 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
          </div>
          <!--  العائلة -->
          <div>
            <label class="block text-md text-gray-700 mb-2">الاسم الأخير</label>
            <input
              type="text"
              required
              placeholder="اكتب الإسم الأخير"
              class="w-full px-4 py-2 border border-gray-300 focus:ring-violet-400 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
          </div>

          <!-- البريد -->
          <!-- <div>
            <label class="block text-md text-gray-700 mb-2">البريد الإلكتروني</label>
            <input
              type="email"
              placeholder="example@email.com"
              class="w-full px-4 py-2 border border-gray-300 focus:ring-violet-400 rounded-md focus:outline-none focus:ring-2 "
            />
          </div> -->

          <!-- النوع -->
          <div>
            <label class="block text-md text-gray-700 mb-2">النوع</label>
            <select
              class="w-full px-4 py-2 border border-gray-300 focus:ring-violet-400 rounded-md focus:outline-none focus:ring-2 "
            >
              <option>ذكر</option>
              <option>أنثى</option>
            </select>
          </div>
          <!-- بلد الاقامة -->
          <div>
            <label class="block text-md text-gray-700 mb-2">بلد الإقامة</label>
            <select
              class="w-full px-4 py-2 border border-gray-300 focus:ring-violet-400 rounded-md focus:outline-none focus:ring-2 "
            >
              <option selected hidden class=" text-gray-50">اختار</option>
              <option>مصر</option>
              <option>السعودية</option>
            </select>
          </div>


          <!-- رقم الجوال -->
          <div>
            <label class="block text-md text-gray-700 mb-2">رقم الجوال</label>
            <div class="flex items-center gap-0">
              <div class="relative">
                <select
                  style=" border-top-right-radius:8px; border-bottom-right-radius:8px;"
                  class="appearance-none w-28 px-3 py-2 border border-gray-300 focus:ring-violet-400 bg-white focus:outline-none focus:ring-2  text-gray-700"
                >
                  <option value="+20">🇪🇬 +20</option>
                  <option value="+966">🇸🇦 +966</option>
                  <option value="+971">🇦🇪 +971</option>
                  <option value="+1">🇺🇸 +1</option>
                </select>
                <span
                  class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400"
                >
                  ▼
                </span>
              </div>

              <input
                type="tel"
                placeholder="100 000 0000"
                class="flex-1 px-4 py-2 border border-gray-300 focus:ring-violet-400  focus:outline-none focus:ring-2 "
                style=" border-top-left-radius:8px; border-bottom-left-radius:8px;"
              />
            </div>
          </div>

                    <!--  المنطقة الزمنية -->
          <div>
            <label class="block text-md text-gray-700 mb-2">المنطقة الزمنية</label>
            <select
              class="w-full px-4 py-2 border border-gray-300 focus:ring-violet-400 rounded-md focus:outline-none focus:ring-2 "
            >
              <option selected hidden class=" text-gray-50">اختار</option>
              <option>مصر</option>
              <option>السعودية</option>
            </select>
          </div>
           <!-- مدة الحجز المسبق -->
            <div>
              <label class="block text-md text-gray-700 mb-2">مدة الحجز المسبق</label>
              <select
                class="w-full px-4 py-2 border  rounded-md focus:outline-none focus:ring-2 focus:ring-violet-400 bg-white"
              >
                <option>يوم واحد</option>
                <option>3 أيام</option>
                <option>أسبوع</option>
                <option>شهر</option>
              </select>
            </div>

            <!-- لغة الإشعارات -->
            <div>
              <label class="block text-md text-gray-700 mb-2">لغة الإشعارات</label>
              <select
                class="w-full px-4 py-2 border  rounded-md focus:outline-none focus:ring-2 focus:ring-violet-400 bg-white"
              >
                <option>العربية</option>
                <option>الإنجليزية</option>
              </select>
            </div>
             <!-- مزامنة التقويم -->
            <div class="flex items-center justify-between md:col-span-1">
              <label class="text-md text-gray-700">مزامنة التقويم</label>
              <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" class="sr-only peer" />
                <div
                  class="w-11 h-6 bg-gray-300 peer-focus:outline-none rounded-full peer peer-checked:bg-violet-500 after:content-[''] after:absolute after:top-[2px] after:right-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-[-20px]"
                ></div>
              </label>
            </div>

            <!-- تمكين الدرس التجريبي -->
            <div class="flex items-center justify-between md:col-span-1">
              <label class="text-md text-gray-700">تمكين الدرس التجريبي</label>
              <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" class="sr-only peer" />
                <div
                  class="w-11 h-6 bg-gray-300 peer-focus:outline-none rounded-full peer peer-checked:bg-violet-500 after:content-[''] after:absolute after:top-[2px] after:right-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-[-20px]"
                ></div>
              </label>
            </div>


          

          

          <!-- زر الحفظ -->
          <div class="md:col-span-2 flex justify-start mt-6 gap-4">
            <button
              type="submit"
              class="px-8 py-2 bg-violet-600 text-white rounded-md hover:bg-white-50 transition"
            >
              حفظ 
            </button>
            <button
              type="submit"
               class="px-8 py-2 border border-violet-600 text-violet-600 bg-white rounded-md hover:bg-violet-600 hover:text-white transition duration-300">
                التالي
            </button>

          </div>
          
        </form>
      </div>

      <!-- تبويب الصور والفيديوهات -->
      <div id="tab2" class="tab-content hidden p-8">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">الصور والفيديوهات</h2>

        <div
          class="border-2 border-dashed border-gray-300 rounded-md p-6 text-center"
        >
          <p class="text-gray-500 mb-3">اسحب وأفلت الصور أو الفيديوهات هنا</p>
          <button
            class="px-5 py-2  text-white rounded-lg  transition"
          >
            اختر ملفات
          </button>
        </div>
      </div>

      <!-- تبويب اللغة -->
      <div id="tab3" class="tab-content hidden p-8">
        <div class="container card mx-auto p-6 bg-white rounded-lg ">


  <div class="grid grid-cols-1 md:grid-cols-[2fr_1fr] gap-6 mb-8">
  <!-- مربع النص -->
  <div>
    <label class="block text-md text-black mb-3">السيرة الذاتية</label>
    <textarea
      rows="5"
      placeholder="اكتب هنا السيرة الذاتية ونقاط قوتك الرئيسية كمحترف ..."
      class="w-full px-5 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-violet-500 resize-none"
    ></textarea>
  </div>

  <!-- اختيار اللغة -->
  <div>
    <label class="block text-md text-black mb-3">اختر اللغة</label>
    <select
      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-violet-500 bg-white text-gray-700"
    >
      <option value="ar">العربية</option>
      <option value="en">English</option>
      <option value="fr">Français</option>
      <option value="de">Deutsch</option>
    </select>
  </div>
</div>


  <!-- الأزرار -->
  <div class="flex justify-start gap-3">
    <!-- زر حفظ -->
    <button
      type="button"
      class="px-8 py-2 bg-violet-600 text-white rounded-md hover:bg-violet-700 transition duration-300"
    >
      حفظ
    </button>

    <!-- زر التالي -->
    <button
      type="button"
      class="px-8 py-2 border border-violet-600 text-violet-600 bg-white rounded-md hover:bg-violet-600 hover:text-white transition duration-300"
    >
      التالي
    </button>
  </div>
        </div>
      </div>
    </div>
    </div>
            <script src="https://cdn.tailwindcss.com"></script>

    <script>
      function showTab(id, btn) {
        
        document
          .querySelectorAll(".tab-content")
          .forEach((tab) => tab.classList.add("hidden"));
        document.getElementById(id).classList.remove("hidden");

       
        document.querySelectorAll(".tab-btn").forEach((b) => {
          b.classList.remove("bg-white", "text-green-700", "shadow-sm", "border");
          b.classList.add("text-gray-600");
       });

        
        btn.classList.add("bg-white", "text-black-700", "shadow-sm", "border");
        btn.classList.remove("text-gray-600");
      }
    </script>


</x-filament-panels::page>