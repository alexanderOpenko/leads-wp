<?php get_header(); ?>
<div class="bg-[#EBF5EF] min-h-screen flex items-center justify-center">
    <div class="max-w-6xl flex md:flex-row flex-col justify-between items-center w-full mx-auto p-6">
        <!-- Left Content -->
        <div class="space-y-6 max-w-[633px] w-full mb-5">
            <h1 class="text-3xl md:text-[48px] font-[600] text-gray-800 md:leading-[62px]">
                Ми завжди готові запропонувати інноваційні та альтернативні шляхи лікування зубів
            </h1>
        </div>

        <!-- Right Form -->
        <div class="bg-white shadow-lg rounded-lg p-6 space-y-4 max-w-[400px] w-full">
            <p class="text-lg font-medium text-gray-700 leading-[26px] font-[600] text-[22px] text-center">
                Заповніть форму та отримайте професійну консультацію
            </p>

            <form class="space-y-4">
                <div class="input-group">
                    <label for="name" class="block text-sm font-medium text-gray-700">Ваше ім'я</label>
                    <input name="name" data-input="name" type="text" id="name"
                        class="form-input w-full border border-gray-300 rounded-lg shadow-sm p-3 px-4 mt-1 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Вкажіть Ваше ім'я">
                    <div class="error-message text-sm text-red-500 mt-1 hidden absolute">Вкажіть Ваше ім'я</div>
                </div>

                <div class="input-group !mt-[20px]">
                    <label for="phone" class="block text-sm font-medium text-gray-700">Ваш телефон</label>
                    <input name="phone" data-input="phone" type="tel" id="phone"
                        class="form-input w-full border border-gray-300 rounded-lg shadow-sm p-3 px-4 mt-1 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <div class="error-message text-sm text-red-500 mt-1 hidden absolute"></div>
                </div>

                <div class="input-group !mt-[20px]">
                    <label for="email" class="block text-sm font-medium text-gray-700">Ваш e-mail</label>
                    <input name="email" data-input="email" type="email" id="email"
                        class="form-input w-full border border-gray-300 rounded-lg shadow-sm p-3 px-4 mt-1 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="email@gmail.com">
                    <div class="error-message text-sm text-red-500 mt-1 hidden absolute">Вкажіть коректний e-mail</div>
                </div>

                <div>
                    <textarea name="problem" class="resize-none	h-[125px] form-input w-full border border-gray-300 rounded-lg shadow-sm p-3 px-4 mt-1 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Коротко опишіть проблему,                       яку хочете вирішити"></textarea>
                </div>

                <button type="submit" class="submit-btn w-full shadow flex items-center justify-center">
                    <div class="text flex items-center">
                        <div class="mr-2 bg-[#E8FB87] rounded w-[8px] h-[8px]">
                        </div>

                        <div>
                            Надіслати
                        </div>
                    </div>

                    <div class="spiner">
                        <svg class="animate-spin h-5 w-5 text-white ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M14 2a10 10 0 0 1 10 10h-4a6 6 0 0 0-6-6V2z"></path>
                        </svg>
                    </div>
                </button>
            </form>

            <div class="text-sm policy text-gray-500">
                Натискаючи на кнопку, я даю згоду на <a href="#" class="color-[#27252F] underline">обробку персональних даних</a>.
            </div>
        </div>
    </div>
</div>

<div class="bg-[#EBF5EF] popup flex items-center justify-center h-screen absolute top-0 left-0 right-0 bottom-0 z-[1] hidden">
    <div class="relative bg-white rounded-2xl shadow-lg px-6 py-16 max-w-[552px] w-full text-center">
        <button class="js-close-popup flex items-center absolute top-3 right-4 text-gray-500 hover:text-gray-700">
            <span>
                Закрити
            </span>

            <div class="ml-2 mt-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M1.21851 2L13.4999 14.2814" stroke="#6F6F72" stroke-linecap="round" />
                    <path d="M13.272 2L0.990552 14.2814" stroke="#6F6F72" stroke-linecap="round" />
                </svg>
            </div>
        </button>

        <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-4">
            <img src="<?php echo get_template_directory_uri() . '/images/rocket.png' ?>" alt="Rocket Icon" class="w-8 h-8">
        </div>

        <p class="text-[15px] font-[500] leading-[21px]">Ваш запит надіслано</p>
        <h2 class="text-black mx-auto my-0 font-[600] max-w-[263px] leading-[49px] text-[40px] font-bold mt-2">
            Дякуємо, що довіряєте!
        </h2>
    </div>
</div>


<?php get_footer(); ?>