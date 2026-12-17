<?php
/**
 * MyGun UI string catalogue.
 *
 * Every fixed piece of interface text the theme renders lives here as a seed and
 * is stored — and edited, in all three languages — in the database under the
 * `mygun_strings` option (MyGun Content → UI Strings). Templates never hold a
 * literal string: they call mygun_s( 'key' ).
 *
 * The array below is the first-install seed and the safety net for keys a site
 * has not saved yet; the database always wins.
 *
 * @package mygun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin grouping for the UI Strings screen.
 *
 * @return array<string,string> group slug => label
 */
function mygun_strings_groups() {
	return array(
		'common'        => __( 'Common / shared', 'mygun' ),
		'header'        => __( 'Header & menu', 'mygun' ),
		'footer'        => __( 'Footer', 'mygun' ),
		'home'          => __( 'Homepage', 'mygun' ),
		'shop'          => __( 'Shop & filters', 'mygun' ),
		'product'       => __( 'Single product', 'mygun' ),
		'specs'         => __( 'Product specifications', 'mygun' ),
		'news'          => __( 'News', 'mygun' ),
		'videos'        => __( 'Videos', 'mygun' ),
		'contact'       => __( 'Contact page', 'mygun' ),
		'profile'       => __( 'Profile page', 'mygun' ),
		'add_product'   => __( 'Add-product page', 'mygun' ),
		'my_products'   => __( 'My listings page', 'mygun' ),
		'messages'      => __( 'System messages', 'mygun' ),
		'js'            => __( 'Browser messages', 'mygun' ),
		'seo'           => __( 'SEO (titles & descriptions)', 'mygun' ),
		'misc'          => __( 'Other', 'mygun' ),
	);
}

/**
 * Seed catalogue: key => array( group, en, ka, ru ).
 *
 * @return array<string,array<string,string>>
 */
function mygun_strings_registry() {
	static $registry = null;
	if ( null !== $registry ) {
		return $registry;
	}
	$registry = array(

		/* ---- common ---- */
		'common.add_product' => array(
			'group' => 'common',
			'en'    => 'Add Product',
			'ka'    => 'პროდუქტის დამატება',
			'ru'    => 'Добавить товар',
		),
		'common.all' => array(
			'group' => 'common',
			'en'    => 'All',
			'ka'    => 'ყველა',
			'ru'    => 'Все',
		),
		'common.category' => array(
			'group' => 'common',
			'en'    => 'Category',
			'ka'    => 'კატეგორია',
			'ru'    => 'Категория',
		),
		'common.confirm_password' => array(
			'group' => 'common',
			'en'    => 'Confirm Password',
			'ka'    => 'გაიმეორეთ პაროლი',
			'ru'    => 'Повторите пароль',
		),
		'common.country_of_manufacture' => array(
			'group' => 'common',
			'en'    => 'Country of manufacture',
			'ka'    => 'მწარმოებელი ქვეყანა',
			'ru'    => 'Страна производства',
		),
		'common.email' => array(
			'group' => 'common',
			'en'    => 'Email',
			'ka'    => 'ელფოსტა',
			'ru'    => 'Email',
		),
		'common.enter_phone_number' => array(
			'group' => 'common',
			'en'    => 'Enter phone number',
			'ka'    => 'შეიყვანეთ ტელეფონის ნომერი',
			'ru'    => 'Введите номер телефона',
		),
		'common.home' => array(
			'group' => 'common',
			'en'    => 'Home',
			'ka'    => 'მთავარი',
			'ru'    => 'Главная',
		),
		'common.latest_videos_from_our_channels' => array(
			'group' => 'common',
			'en'    => 'Latest videos from our channels',
			'ka'    => 'უახლესი ვიდეოები ჩვენი არხებიდან',
			'ru'    => 'Последние видео с наших каналов',
		),
		'common.length_mm' => array(
			'group' => 'common',
			'en'    => 'Length (mm)',
			'ka'    => 'სიგრძე',
			'ru'    => 'Длина (мм)',
		),
		'common.login' => array(
			'group' => 'common',
			'en'    => 'Login',
			'ka'    => 'შესვლა',
			'ru'    => 'Вход',
		),
		'common.magazine_capacity' => array(
			'group' => 'common',
			'en'    => 'Magazine capacity',
			'ka'    => 'მჭიდის ტევადობა',
			'ru'    => 'Ёмкость магазина',
		),
		'common.new' => array(
			'group' => 'common',
			'en'    => 'New',
			'ka'    => 'ახალი',
			'ru'    => 'Новое',
		),
		'common.news' => array(
			'group' => 'common',
			'en'    => 'News',
			'ka'    => 'სიახლეები',
			'ru'    => 'Новости',
		),
		'common.next' => array(
			'group' => 'common',
			'en'    => 'Next',
			'ka'    => 'შემდეგი',
			'ru'    => 'Вперёд',
		),
		'common.no' => array(
			'group' => 'common',
			'en'    => 'No',
			'ka'    => 'არა',
			'ru'    => 'Нет',
		),
		'common.optics' => array(
			'group' => 'common',
			'en'    => 'Optics',
			'ka'    => 'ოპტიკა',
			'ru'    => 'Оптика',
		),
		'common.phone_number' => array(
			'group' => 'common',
			'en'    => 'Phone Number',
			'ka'    => 'ტელეფონის ნომერი',
			'ru'    => 'Номер телефона',
		),
		'common.previous' => array(
			'group' => 'common',
			'en'    => 'Previous',
			'ka'    => 'წინა',
			'ru'    => 'Назад',
		),
		'common.price_on_request' => array(
			'group' => 'common',
			'en'    => 'Price on request',
			'ka'    => 'ფასი მოთხოვნით',
			'ru'    => 'Цена по запросу',
		),
		'common.read_more' => array(
			'group' => 'common',
			'en'    => 'Read More',
			'ka'    => 'დაწვრილებით',
			'ru'    => 'Подробнее',
		),
		'common.read_more_2' => array(
			'group' => 'common',
			'en'    => 'Read More',
			'ka'    => 'სრულად',
			'ru'    => 'Подробнее',
		),
		'common.register' => array(
			'group' => 'common',
			'en'    => 'Register',
			'ka'    => 'რეგისტრაცია',
			'ru'    => 'Регистрация',
		),
		'common.send_now' => array(
			'group' => 'common',
			'en'    => 'Send Now',
			'ka'    => 'გაგზავნა',
			'ru'    => 'Отправить',
		),
		'common.shop' => array(
			'group' => 'common',
			'en'    => 'Shop',
			'ka'    => 'მაღაზია',
			'ru'    => 'Магазин',
		),
		'common.stock' => array(
			'group' => 'common',
			'en'    => 'Stock',
			'ka'    => 'კონდახი',
			'ru'    => 'Приклад',
		),
		'common.used' => array(
			'group' => 'common',
			'en'    => 'Used',
			'ka'    => 'მეორადი',
			'ru'    => 'Б/у',
		),
		'common.videos' => array(
			'group' => 'common',
			'en'    => 'Videos',
			'ka'    => 'ვიდეოები',
			'ru'    => 'Видео',
		),
		'common.view_product' => array(
			'group' => 'common',
			'en'    => 'View Product',
			'ka'    => 'პროდუქტის ნახვა',
			'ru'    => 'Смотреть товар',
		),
		'common.weight_g' => array(
			'group' => 'common',
			'en'    => 'Weight (g)',
			'ka'    => 'წონა',
			'ru'    => 'Вес (г)',
		),
		'common.yes' => array(
			'group' => 'common',
			'en'    => 'Yes',
			'ka'    => 'დიახ',
			'ru'    => 'Да',
		),

		/* ---- header ---- */
		'header.admin_panel' => array(
			'group' => 'header',
			'en'    => 'Admin Panel',
			'ka'    => 'ადმინ პანელი',
			'ru'    => 'Админ-панель',
		),
		'header.logout' => array(
			'group' => 'header',
			'en'    => 'Logout',
			'ka'    => 'გასვლა',
			'ru'    => 'Выход',
		),
		'header.profile' => array(
			'group' => 'header',
			'en'    => 'Profile',
			'ka'    => 'პროფილი',
			'ru'    => 'Профиль',
		),

		/* ---- footer ---- */
		'footer.all_modern_weapon_enthusiasts_can_appreciate' => array(
			'group' => 'footer',
			'en'    => 'All modern weapon enthusiasts can appreciate our broad services and experienced support team.',
			'ka'    => 'თანამედროვე იარაღის მოყვარულებისთვის გვაქვს ფართო სერვისები და გამოცდილი მხარდაჭერის გუნდი.',
			'ru'    => 'Все ценители современного оружия оценят наш широкий сервис и опытную команду поддержки.',
		),
		'footer.already_have_an_account' => array(
			'group' => 'footer',
			'en'    => 'Already have an account?',
			'ka'    => 'უკვე გაქვთ ანგარიში?',
			'ru'    => 'Уже есть аккаунт?',
		),
		'footer.authorization' => array(
			'group' => 'footer',
			'en'    => 'Authorization',
			'ka'    => 'ავტორიზაცია',
			'ru'    => 'Авторизация',
		),
		'footer.confirm_password' => array(
			'group' => 'footer',
			'en'    => 'Confirm password',
			'ka'    => 'გაიმეორეთ პაროლი',
			'ru'    => 'Повторите пароль',
		),
		'footer.don_t_have_an_account' => array(
			'group' => 'footer',
			'en'    => 'Don\'t have an account?',
			'ka'    => 'არ გაქვთ ანგარიში?',
			'ru'    => 'Нет аккаунта?',
		),
		'footer.enter_email' => array(
			'group' => 'footer',
			'en'    => 'Enter email',
			'ka'    => 'შეიყვანეთ ელფოსტა',
			'ru'    => 'Введите email',
		),
		'footer.enter_password' => array(
			'group' => 'footer',
			'en'    => 'Enter password',
			'ka'    => 'შეიყვანეთ პაროლი',
			'ru'    => 'Введите пароль',
		),
		'footer.enter_username' => array(
			'group' => 'footer',
			'en'    => 'Enter username',
			'ka'    => 'შეიყვანეთ სახელი',
			'ru'    => 'Введите имя',
		),
		'footer.enter_username_or_email' => array(
			'group' => 'footer',
			'en'    => 'Enter username or email',
			'ka'    => 'შეიყვანეთ სახელი ან ელფოსტა',
			'ru'    => 'Введите имя или email',
		),
		'footer.for_more_products_and_offers_click_here' => array(
			'group' => 'footer',
			'en'    => 'For more products and offers, click here!',
			'ka'    => 'მეტი პროდუქტისა და შეთავაზებისთვის დააჭირეთ აქ!',
			'ru'    => 'Больше товаров и предложений — нажмите здесь!',
		),
		'footer.forgot_password' => array(
			'group' => 'footer',
			'en'    => 'Forgot password?',
			'ka'    => 'დაგავიწყდათ პაროლი?',
			'ru'    => 'Забыли пароль?',
		),
		'footer.password' => array(
			'group' => 'footer',
			'en'    => 'Password',
			'ka'    => 'პაროლი',
			'ru'    => 'Пароль',
		),
		'footer.product_shop' => array(
			'group' => 'footer',
			'en'    => 'Product Shop',
			'ka'    => 'პროდუქტების მაღაზია',
			'ru'    => 'Магазин',
		),
		'footer.registration' => array(
			'group' => 'footer',
			'en'    => 'Registration',
			'ka'    => 'რეგისტრაცია',
			'ru'    => 'Регистрация',
		),
		'footer.remember_me' => array(
			'group' => 'footer',
			'en'    => 'Remember me',
			'ka'    => 'დამიმახსოვრე',
			'ru'    => 'Запомнить меня',
		),
		'footer.username' => array(
			'group' => 'footer',
			'en'    => 'Username',
			'ka'    => 'მომხმარებლის სახელი',
			'ru'    => 'Имя пользователя',
		),
		'footer.username_or_email' => array(
			'group' => 'footer',
			'en'    => 'Username or Email',
			'ka'    => 'მომხმარებლის სახელი ან ელფოსტა',
			'ru'    => 'Имя пользователя или Email',
		),

		/* ---- home ---- */
		'home.age' => array(
			'group' => 'home',
			'en'    => 'Age',
			'ka'    => 'ასაკი',
			'ru'    => 'Возраст',
		),
		'home.all_modern_weapon_enthusiasts_can_appreciate' => array(
			'group' => 'home',
			'en'    => 'All modern weapon enthusiasts can appreciate our broad services and premium support.',
			'ka'    => 'თანამედროვე იარაღის მოყვარულებისთვის გთავაზობთ ფართო სერვისებსა და ხარისხიან მხარდაჭერას.',
			'ru'    => 'Ценители современного оружия оценят наш широкий сервис и премиальную поддержку.',
		),
		'home.coming_soon' => array(
			'group' => 'home',
			'en'    => 'Coming soon',
			'ka'    => 'მალე იქნება',
			'ru'    => 'Скоро',
		),
		'home.email_address' => array(
			'group' => 'home',
			'en'    => 'Email Address',
			'ka'    => 'ელფოსტის მისამართი',
			'ru'    => 'Адрес эл. почты',
		),
		'home.full_name' => array(
			'group' => 'home',
			'en'    => 'Full Name',
			'ka'    => 'სრული სახელი',
			'ru'    => 'Полное имя',
		),
		'home.get_our_latest_news' => array(
			'group' => 'home',
			'en'    => 'Get Our Latest News',
			'ka'    => 'მიიღეთ უახლესი სიახლეები',
			'ru'    => 'Получайте наши новости',
		),
		'home.latest_news' => array(
			'group' => 'home',
			'en'    => 'Latest News',
			'ka'    => 'სიახლეები',
			'ru'    => 'Новости',
		),
		'home.message' => array(
			'group' => 'home',
			'en'    => 'Message',
			'ka'    => 'შეტყობინება',
			'ru'    => 'Сообщение',
		),
		'home.no_products_listed_yet' => array(
			'group' => 'home',
			'en'    => 'No products listed yet.',
			'ka'    => 'პროდუქტები ჯერ არ არის.',
			'ru'    => 'Товары пока не добавлены.',
		),
		'home.our_experienced_team_provides_broad_services' => array(
			'group' => 'home',
			'en'    => 'Our experienced team provides broad services and practical support for modern weapon enthusiasts.',
			'ka'    => 'ჩვენი გამოცდილი გუნდი თანამედროვე იარაღის მოყვარულებს სთავაზობს ფართო სერვისებსა და პრაქტიკულ მხარდაჭერას.',
			'ru'    => 'Наша опытная команда предоставляет широкий сервис и практическую поддержку ценителям современного оружия.',
		),
		'home.our_products' => array(
			'group' => 'home',
			'en'    => 'Our Products',
			'ka'    => 'ჩვენი პროდუქტები',
			'ru'    => 'Наши товары',
		),
		'home.our_team_provides_practical_guidance_safe_tr' => array(
			'group' => 'home',
			'en'    => 'Our team provides practical guidance, safe training methods, and personalized support for all experience levels.',
			'ka'    => 'ჩვენი გუნდი გთავაზობთ პრაქტიკულ გზამკვლევს, უსაფრთხო ვარჯიშის მეთოდებსა და ინდივიდუალურ მხარდაჭერას ყველა დონეზე.',
			'ru'    => 'Наша команда обеспечивает практическое руководство, безопасные методы тренировок и индивидуальную поддержку для всех уровней.',
		),
		'home.phone_no' => array(
			'group' => 'home',
			'en'    => 'Phone No.',
			'ka'    => 'ტელეფონის ნომერი',
			'ru'    => 'Номер телефона',
		),
		'home.products' => array(
			'group' => 'home',
			'en'    => 'Products',
			'ka'    => 'პროდუქტი',
			'ru'    => 'товаров',
		),
		'home.stay_up_to_date_with_our_latest_news_and_upd' => array(
			'group' => 'home',
			'en'    => 'Stay up to date with our latest news and updates.',
			'ka'    => 'იყავი კურსში უახლესი სიახლეებისა და განახლებების შესახებ.',
			'ru'    => 'Будьте в курсе наших последних новостей и обновлений.',
		),
		'home.subscribe' => array(
			'group' => 'home',
			'en'    => 'Subscribe',
			'ka'    => 'გამოწერა',
			'ru'    => 'Подписаться',
		),
		'home.subscribe_to_our_newsletter_now' => array(
			'group' => 'home',
			'en'    => 'Subscribe to our newsletter now!',
			'ka'    => 'გამოიწერეთ ჩვენი ნიუსლეთერი ახლავე!',
			'ru'    => 'Подпишитесь на нашу рассылку!',
		),
		'home.this_platform_modernizes_the_purchasing_proc' => array(
			'group' => 'home',
			'en'    => 'This platform modernizes the purchasing process and gives customers a faster, easier experience.',
			'ka'    => 'ეს პლატფორმა შესყიდვის პროცესს ამარტივებს და მომხმარებელს აძლევს უფრო სწრაფ და მოსახერხებელ გამოცდილებას.',
			'ru'    => 'Эта платформа упрощает процесс покупки и делает опыт клиента быстрее и удобнее.',
		),
		'home.video_gallery' => array(
			'group' => 'home',
			'en'    => 'Video Gallery',
			'ka'    => 'ვიდეო გალერეა',
			'ru'    => 'Видеогалерея',
		),
		'home.view_all' => array(
			'group' => 'home',
			'en'    => 'View All',
			'ka'    => 'ყველას ნახვა',
			'ru'    => 'Смотреть все',
		),
		'home.watch_our_latest_weapon_showcases_and_video' => array(
			'group' => 'home',
			'en'    => 'Watch our latest weapon showcases and video highlights.',
			'ka'    => 'ნახეთ ჩვენი უახლესი იარაღის მიმოხილვები და ვიდეო გამორჩეულები.',
			'ru'    => 'Смотрите наши последние обзоры оружия и видео.',
		),
		'home.weapon_trainings' => array(
			'group' => 'home',
			'en'    => 'Weapon Trainings',
			'ka'    => 'იარაღის ვარჯიშები',
			'ru'    => 'Оружейные тренировки',
		),
		'home.who_we_are' => array(
			'group' => 'home',
			'en'    => 'Who We Are',
			'ka'    => 'ვინ ვართ ჩვენ',
			'ru'    => 'Кто мы',
		),
		'home.with_state_of_the_art_indoor_training_facili' => array(
			'group' => 'home',
			'en'    => 'With state-of-the-art indoor training facilities and a full-service custom shop, we can accommodate most requests.',
			'ka'    => 'თანამედროვე დახურული სასწავლო ინფრასტრუქტურითა და სრულფასოვანი სერვისით, ჩვენ ვაკმაყოფილებთ თქვენს უმეტეს მოთხოვნას.',
			'ru'    => 'Благодаря современному крытому тренировочному центру и полному сервису мы можем удовлетворить большинство запросов.',
		),
		'home.with_state_of_the_art_indoor_training_facili_2' => array(
			'group' => 'home',
			'en'    => 'With state-of-the-art indoor training facilities and full-service custom shop, we can accommodate most requests.',
			'ka'    => 'თანამედროვე ინფრასტრუქტურითა და სრულფასოვანი სერვისით, ჩვენ ვაკმაყოფილებთ თქვენს მოთხოვნებს.',
			'ru'    => 'С современным крытым тренировочным центром и полным сервисом мы удовлетворим большинство запросов.',
		),

		/* ---- shop ---- */
		'shop.all_products' => array(
			'group' => 'shop',
			'en'    => 'All Products',
			'ka'    => 'ყველა პროდუქტი',
			'ru'    => 'Все товары',
		),
		'shop.categories' => array(
			'group' => 'shop',
			'en'    => 'Categ<span>ories</span>',
			'ka'    => 'კატეგ<span>ორიები</span>',
			'ru'    => 'Катег<span>ории</span>',
		),
		'shop.clear_filters' => array(
			'group' => 'shop',
			'en'    => 'Clear filters',
			'ka'    => 'გასუფთავება',
			'ru'    => 'Сбросить фильтры',
		),
		'shop.filter' => array(
			'group' => 'shop',
			'en'    => 'FILTER',
			'ka'    => 'გაფილტვრა',
			'ru'    => 'ФИЛЬТР',
		),
		'shop.filter_by_price' => array(
			'group' => 'shop',
			'en'    => 'Filter by <span>price</span>',
			'ka'    => 'ფილტრი <span>ფასით</span>',
			'ru'    => 'Фильтр по <span>цене</span>',
		),
		'shop.from' => array(
			'group' => 'shop',
			'en'    => 'From',
			'ka'    => 'დან',
			'ru'    => 'От',
		),
		'shop.max' => array(
			'group' => 'shop',
			'en'    => 'Max ₾',
			'ka'    => 'მაქს. ₾',
			'ru'    => 'Макс ₾',
		),
		'shop.min' => array(
			'group' => 'shop',
			'en'    => 'Min ₾',
			'ka'    => 'მინ. ₾',
			'ru'    => 'Мин ₾',
		),
		'shop.newest' => array(
			'group' => 'shop',
			'en'    => 'Newest',
			'ka'    => 'უახლესი',
			'ru'    => 'Новые',
		),
		'shop.no_products_found' => array(
			'group' => 'shop',
			'en'    => 'No products found.',
			'ka'    => 'პროდუქტები ვერ მოიძებნა.',
			'ru'    => 'Товары не найдены.',
		),
		'shop.no_products_to_show' => array(
			'group' => 'shop',
			'en'    => 'No products to show.',
			'ka'    => 'პროდუქტები არ არის.',
			'ru'    => 'Нет товаров для показа.',
		),
		'shop.of_total_results' => array(
			'group' => 'shop',
			'en'    => 'of %total% results',
			'ka'    => '%total% შედეგიდან',
			'ru'    => 'из %total%',
		),
		'shop.price_high_to_low' => array(
			'group' => 'shop',
			'en'    => 'Price: High to Low',
			'ka'    => 'ფასი: მაღლიდან დაბლისკენ',
			'ru'    => 'Цена: по убыванию',
		),
		'shop.price_low_to_high' => array(
			'group' => 'shop',
			'en'    => 'Price: Low to High',
			'ka'    => 'ფასი: დაბლიდან მაღლისკენ',
			'ru'    => 'Цена: по возрастанию',
		),
		'shop.showing_start_end' => array(
			'group' => 'shop',
			'en'    => 'Showing %start%–%end%',
			'ka'    => 'აჩვენებს %start%–%end%',
			'ru'    => 'Показано %start%–%end%',
		),
		'shop.sort_products' => array(
			'group' => 'shop',
			'en'    => 'Sort products',
			'ka'    => 'პროდუქტების დალაგება',
			'ru'    => 'Сортировать товары',
		),
		'shop.to' => array(
			'group' => 'shop',
			'en'    => 'To',
			'ka'    => 'მდე',
			'ru'    => 'До',
		),

		/* ---- product ---- */
		'product.call_seller' => array(
			'group' => 'product',
			'en'    => 'Call Seller',
			'ka'    => 'დარეკვა',
			'ru'    => 'Позвонить продавцу',
		),
		'product.share' => array(
			'group' => 'product',
			'en'    => 'Share',
			'ka'    => 'გაზიარება',
			'ru'    => 'Поделиться',
		),
		'product.copy_link' => array(
			'group' => 'product',
			'en'    => 'Copy link',
			'ka'    => 'ბმულის კოპირება',
			'ru'    => 'Скопировать ссылку',
		),
		'product.link_copied' => array(
			'group' => 'product',
			'en'    => 'Link copied',
			'ka'    => 'ბმული დაკოპირდა',
			'ru'    => 'Ссылка скопирована',
		),
		'product.views' => array(
			'group' => 'product',
			'en'    => 'Views',
			'ka'    => 'ნახვები',
			'ru'    => 'Просмотры',
		),
		'product.related_products' => array(
			'group' => 'product',
			'en'    => 'Related Products',
			'ka'    => 'მსგავსი პროდუქტები',
			'ru'    => 'Похожие товары',
		),

		/* ---- specs ---- */
		'specs.specifications' => array(
			'group' => 'specs',
			'en'    => 'Specifications',
			'ka'    => 'მახასიათებლები',
			'ru'    => 'Характеристики',
		),

		/* ---- news ---- */
		'news.all_news' => array(
			'group' => 'news',
			'en'    => 'All news',
			'ka'    => 'ყველა სიახლე',
			'ru'    => 'Все новости',
		),
		'news.featured' => array(
			'group' => 'news',
			'en'    => 'Featured',
			'ka'    => 'რჩეული',
			'ru'    => 'Главное',
		),
		'news.no_news_hint' => array(
			'group' => 'news',
			'en'    => 'New articles will appear here as soon as they are published.',
			'ka'    => 'ახალი სტატიები აქ გამოჩნდება გამოქვეყნებისთანავე.',
			'ru'    => 'Новые статьи появятся здесь сразу после публикации.',
		),
		'news.latest_news_and_updates' => array(
			'group' => 'news',
			'en'    => 'Latest news and updates',
			'ka'    => 'უახლესი სიახლეები და განახლებები',
			'ru'    => 'Последние новости и обновления',
		),
		'news.no_news_articles_found' => array(
			'group' => 'news',
			'en'    => 'No news articles found.',
			'ka'    => 'სიახლეები ვერ მოიძებნა.',
			'ru'    => 'Новостей не найдено.',
		),
		'news.related_news' => array(
			'group' => 'news',
			'en'    => 'Related News',
			'ka'    => 'მსგავსი სიახლეები',
			'ru'    => 'Похожие новости',
		),
		'news.share' => array(
			'group' => 'news',
			'en'    => 'Share:',
			'ka'    => 'გაზიარება:',
			'ru'    => 'Поделиться:',
		),

		/* ---- contact ---- */
		'contact.address' => array(
			'group' => 'contact',
			'en'    => 'Address',
			'ka'    => 'მისამართი',
			'ru'    => 'Адрес',
		),
		'contact.contact' => array(
			'group' => 'contact',
			'en'    => 'Contact',
			'ka'    => 'კონტაქტი',
			'ru'    => 'Контакты',
		),
		'contact.contact_information' => array(
			'group' => 'contact',
			'en'    => 'Contact Information',
			'ka'    => 'საკონტაქტო ინფორმაცია',
			'ru'    => 'Контактная информация',
		),
		'contact.contact_us' => array(
			'group' => 'contact',
			'en'    => 'Contact Us',
			'ka'    => 'დაგვიკავშირდით',
			'ru'    => 'Свяжитесь с нами',
		),
		'contact.email' => array(
			'group' => 'contact',
			'en'    => 'Email *',
			'ka'    => 'ელფოსტა *',
			'ru'    => 'Email *',
		),
		'contact.full_name' => array(
			'group' => 'contact',
			'en'    => 'Full Name *',
			'ka'    => 'სრული სახელი *',
			'ru'    => 'Полное имя *',
		),
		'contact.get_in_touch' => array(
			'group' => 'contact',
			'en'    => 'Get in Touch',
			'ka'    => 'მოგვწერეთ',
			'ru'    => 'Напишите нам',
		),
		'contact.message' => array(
			'group' => 'contact',
			'en'    => 'Message *',
			'ka'    => 'შეტყობინება *',
			'ru'    => 'Сообщение *',
		),
		'contact.mon_sat_10_00_19_00' => array(
			'group' => 'contact',
			'en'    => 'Mon–Sat: 10:00 – 19:00',
			'ka'    => 'ორშ–შაბ: 10:00 – 19:00',
			'ru'    => 'Пн–Сб: 10:00 – 19:00',
		),
		'contact.phone' => array(
			'group' => 'contact',
			'en'    => 'Phone',
			'ka'    => 'ტელეფონი',
			'ru'    => 'Телефон',
		),
		'contact.reach_out_to_us_our_team_is_ready_to_help_wi' => array(
			'group' => 'contact',
			'en'    => 'Reach out to us — our team is ready to help with any question about our products and services.',
			'ka'    => 'დაგვიკავშირდით — ჩვენი გუნდი მზადაა დაგეხმაროთ ნებისმიერ კითხვაზე ჩვენი პროდუქციისა და სერვისების შესახებ.',
			'ru'    => 'Свяжитесь с нами — наша команда готова помочь с любым вопросом о товарах и услугах.',
		),
		'contact.subject' => array(
			'group' => 'contact',
			'en'    => 'Subject',
			'ka'    => 'თემა',
			'ru'    => 'Тема',
		),
		'contact.tbilisi_georgia' => array(
			'group' => 'contact',
			'en'    => 'Tbilisi, Georgia',
			'ka'    => 'თბილისი, საქართველო',
			'ru'    => 'Тбилиси, Грузия',
		),
		'contact.working_hours' => array(
			'group' => 'contact',
			'en'    => 'Working Hours',
			'ka'    => 'სამუშაო საათები',
			'ru'    => 'Часы работы',
		),

		/* ---- profile ---- */
		'profile.about_me' => array(
			'group' => 'profile',
			'en'    => 'About Me',
			'ka'    => 'ჩემს შესახებ',
			'ru'    => 'Обо мне',
		),
		'profile.change_password' => array(
			'group' => 'profile',
			'en'    => 'Change Password',
			'ka'    => 'პაროლის შეცვლა',
			'ru'    => 'Изменить пароль',
		),
		'profile.changing' => array(
			'group' => 'profile',
			'en'    => 'Changing...',
			'ka'    => 'იცვლება...',
			'ru'    => 'Изменение...',
		),
		'profile.confirm_new_password' => array(
			'group' => 'profile',
			'en'    => 'Confirm new password',
			'ka'    => 'გაიმეორეთ ახალი პაროლი',
			'ru'    => 'Повторите новый пароль',
		),
		'profile.contact_admin_to_change_email' => array(
			'group' => 'profile',
			'en'    => 'Contact admin to change email',
			'ka'    => 'ელფოსტის შესაცვლელად მიმართეთ ადმინს',
			'ru'    => 'Для смены email обратитесь к администратору',
		),
		'profile.current_password' => array(
			'group' => 'profile',
			'en'    => 'Current Password',
			'ka'    => 'მიმდინარე პაროლი',
			'ru'    => 'Текущий пароль',
		),
		'profile.display_name' => array(
			'group' => 'profile',
			'en'    => 'Display Name',
			'ka'    => 'სახელი',
			'ru'    => 'Отображаемое имя',
		),
		'profile.draft' => array(
			'group' => 'profile',
			'en'    => 'Draft',
			'ka'    => 'დრაფტი',
			'ru'    => 'Черновик',
		),
		'profile.edit_profile' => array(
			'group' => 'profile',
			'en'    => 'Edit Profile',
			'ka'    => 'პროფილის რედაქტირება',
			'ru'    => 'Редактировать профиль',
		),
		'profile.enter_current_password' => array(
			'group' => 'profile',
			'en'    => 'Enter current password',
			'ka'    => 'შეიყვანეთ მიმდინარე პაროლი',
			'ru'    => 'Введите текущий пароль',
		),
		'profile.enter_new_password' => array(
			'group' => 'profile',
			'en'    => 'Enter new password',
			'ka'    => 'შეიყვანეთ ახალი პაროლი',
			'ru'    => 'Введите новый пароль',
		),
		'profile.manage_your_account_settings_and_products' => array(
			'group' => 'profile',
			'en'    => 'Manage your account settings and products',
			'ka'    => 'მართეთ თქვენი ანგარიშის პარამეტრები და პროდუქტები',
			'ru'    => 'Управляйте настройками аккаунта и товарами',
		),
		'profile.member_since' => array(
			'group' => 'profile',
			'en'    => 'Member since',
			'ka'    => 'წევრი',
			'ru'    => 'Участник с',
		),
		'profile.my_products' => array(
			'group' => 'profile',
			'en'    => 'My Products',
			'ka'    => 'ჩემი პროდუქტები',
			'ru'    => 'Мои товары',
		),
		'profile.my_profile' => array(
			'group' => 'profile',
			'en'    => 'My Profile',
			'ka'    => 'ჩემი პროფილი',
			'ru'    => 'Мой профиль',
		),
		'profile.new_password' => array(
			'group' => 'profile',
			'en'    => 'New Password',
			'ka'    => 'ახალი პაროლი',
			'ru'    => 'Новый пароль',
		),
		'profile.pending' => array(
			'group' => 'profile',
			'en'    => 'Pending',
			'ka'    => 'მოლოდინში',
			'ru'    => 'На модерации',
		),
		'profile.published' => array(
			'group' => 'profile',
			'en'    => 'Published',
			'ka'    => 'გამოქვეყნებული',
			'ru'    => 'Опубликовано',
		),
		'profile.save_changes' => array(
			'group' => 'profile',
			'en'    => 'Save Changes',
			'ka'    => 'ცვლილებების შენახვა',
			'ru'    => 'Сохранить изменения',
		),
		'profile.saving' => array(
			'group' => 'profile',
			'en'    => 'Saving...',
			'ka'    => 'ინახება...',
			'ru'    => 'Сохранение...',
		),
		'profile.tell_something_about_yourself' => array(
			'group' => 'profile',
			'en'    => 'Tell something about yourself...',
			'ka'    => 'მოგვიყევით თქვენს შესახებ...',
			'ru'    => 'Расскажите о себе...',
		),
		'profile.view' => array(
			'group' => 'profile',
			'en'    => 'View',
			'ka'    => 'ნახვა',
			'ru'    => 'Просмотр',
		),
		'profile.you_have_not_added_any_products_yet' => array(
			'group' => 'profile',
			'en'    => 'You have not added any products yet.',
			'ka'    => 'თქვენ ჯერ არ დაგიმატებიათ პროდუქტი.',
			'ru'    => 'Вы ещё не добавили ни одного товара.',
		),
		'profile.your_display_name' => array(
			'group' => 'profile',
			'en'    => 'Your display name',
			'ka'    => 'თქვენი სახელი',
			'ru'    => 'Ваше имя',
		),

		/* ---- add_product ---- */
		'add_product.adding' => array(
			'group' => 'add_product',
			'en'    => 'Adding...',
			'ka'    => 'ემატება...',
			'ru'    => 'Добавление...',
		),
		'add_product.body' => array(
			'group' => 'add_product',
			'en'    => 'Body',
			'ka'    => 'კორპუსი',
			'ru'    => 'Корпус',
		),
		'add_product.caliber' => array(
			'group' => 'add_product',
			'en'    => 'Caliber',
			'ka'    => 'კალიბრი',
			'ru'    => 'Калибр',
		),
		'add_product.click_or_drag_to_upload_gallery_images' => array(
			'group' => 'add_product',
			'en'    => 'Click or drag to upload gallery images',
			'ka'    => 'დააკლიკეთ ან ჩააგდეთ გალერეის სურათები',
			'ru'    => 'Нажмите или перетащите изображения галереи',
		),
		'add_product.click_or_drag_to_upload_main_image' => array(
			'group' => 'add_product',
			'en'    => 'Click or drag to upload main image',
			'ka'    => 'დააკლიკეთ ან ჩააგდეთ მთავარი სურათი',
			'ru'    => 'Нажмите или перетащите главное изображение',
		),
		'add_product.condition' => array(
			'group' => 'add_product',
			'en'    => 'Condition',
			'ka'    => 'მდგომარეობა',
			'ru'    => 'Состояние',
		),
		'add_product.describe_your_product_in_detail' => array(
			'group' => 'add_product',
			'en'    => 'Describe your product in detail...',
			'ka'    => 'აღწერეთ პროდუქტი დეტალურად...',
			'ru'    => 'Опишите товар подробно...',
		),
		'add_product.description' => array(
			'group' => 'add_product',
			'en'    => 'Description',
			'ka'    => 'აღწერა',
			'ru'    => 'Описание',
		),
		'add_product.enter_price' => array(
			'group' => 'add_product',
			'en'    => 'Enter price',
			'ka'    => 'შეიყვანეთ ფასი',
			'ru'    => 'Введите цену',
		),
		'add_product.enter_product_name' => array(
			'group' => 'add_product',
			'en'    => 'Enter product name',
			'ka'    => 'შეიყვანეთ პროდუქტის სახელი',
			'ru'    => 'Введите название товара',
		),
		'add_product.fill_in_the_details_below_to_list_your_produ' => array(
			'group' => 'add_product',
			'en'    => 'Fill in the details below to list your product',
			'ka'    => 'შეავსეთ ქვემოთ მოცემული ველები პროდუქტის დასამატებლად',
			'ru'    => 'Заполните поля ниже, чтобы разместить товар',
		),
		'add_product.firearm_type' => array(
			'group' => 'add_product',
			'en'    => 'Firearm type',
			'ka'    => 'ცეცხლსასროლი იარაღის სახეობა',
			'ru'    => 'Тип оружия',
		),
		'add_product.gallery_images' => array(
			'group' => 'add_product',
			'en'    => 'Gallery Images',
			'ka'    => 'გალერეის სურათები',
			'ru'    => 'Изображения галереи',
		),
		'add_product.jpg_png_webp_max_5mb' => array(
			'group' => 'add_product',
			'en'    => 'JPG, PNG, WEBP (max 5MB)',
			'ka'    => 'JPG, PNG, WEBP (მაქს. 5MB)',
			'ru'    => 'JPG, PNG, WEBP (макс. 5MB)',
		),
		'add_product.jpg_png_webp_max_5mb_each' => array(
			'group' => 'add_product',
			'en'    => 'JPG, PNG, WEBP (max 5MB each)',
			'ka'    => 'JPG, PNG, WEBP (თითო მაქს. 5MB)',
			'ru'    => 'JPG, PNG, WEBP (каждое макс. 5MB)',
		),
		'add_product.length_mm' => array(
			'group' => 'add_product',
			'en'    => 'Length (mm)',
			'ka'    => 'სიგრძე (მმ)',
			'ru'    => 'Длина (мм)',
		),
		'add_product.location' => array(
			'group' => 'add_product',
			'en'    => 'Location',
			'ka'    => 'მდებარეობა',
			'ru'    => 'Местоположение',
		),
		'add_product.main_image' => array(
			'group' => 'add_product',
			'en'    => 'Main Image',
			'ka'    => 'მთავარი სურათი',
			'ru'    => 'Главное изображение',
		),
		'add_product.not_set' => array(
			'group' => 'add_product',
			'en'    => '— Not set —',
			'ka'    => '— არ არის არჩეული —',
			'ru'    => '— Не указано —',
		),
		'add_product.optional' => array(
			'group' => 'add_product',
			'en'    => 'Optional',
			'ka'    => 'არასავალდებულო',
			'ru'    => 'Необязательно',
		),
		'add_product.price' => array(
			'group' => 'add_product',
			'en'    => 'Price',
			'ka'    => 'ფასი',
			'ru'    => 'Цена',
		),
		'add_product.product_name' => array(
			'group' => 'add_product',
			'en'    => 'Product Name',
			'ka'    => 'პროდუქტის სახელი',
			'ru'    => 'Название товара',
		),
		'add_product.select_category' => array(
			'group' => 'add_product',
			'en'    => '-- Select Category --',
			'ka'    => '-- აირჩიეთ კატეგორია --',
			'ru'    => '-- Выберите категорию --',
		),
		'add_product.stock_buttstock' => array(
			'group' => 'add_product',
			'en'    => 'Stock (buttstock)',
			'ka'    => 'კონდახი',
			'ru'    => 'Приклад',
		),
		'add_product.up_to_5_images' => array(
			'group' => 'add_product',
			'en'    => 'up to 5 images',
			'ka'    => 'მაქს. 5 სურათი',
			'ru'    => 'до 5 изображений',
		),
		'add_product.weight_g' => array(
			'group' => 'add_product',
			'en'    => 'Weight (g)',
			'ka'    => 'წონა (გრ)',
			'ru'    => 'Вес (г)',
		),

		/* ---- messages ---- */
		'messages.current_password_is_incorrect' => array(
			'group' => 'messages',
			'en'    => 'Current password is incorrect.',
			'ka'    => 'მიმდინარე პაროლი არასწორია.',
			'ru'    => 'Текущий пароль неверен.',
		),
		'messages.failed_to_add_product_please_try_again' => array(
			'group' => 'messages',
			'en'    => 'Failed to add product. Please try again.',
			'ka'    => 'პროდუქტის დამატება ვერ მოხერხდა. სცადეთ თავიდან.',
			'ru'    => 'Не удалось добавить товар. Попробуйте снова.',
		),
		'messages.failed_to_send_message_please_try_again_late' => array(
			'group' => 'messages',
			'en'    => 'Failed to send message. Please try again later.',
			'ka'    => 'შეტყობინების გაგზავნა ვერ მოხერხდა. სცადეთ მოგვიანებით.',
			'ru'    => 'Не удалось отправить сообщение. Повторите попытку позже.',
		),
		'messages.failed_to_update_profile' => array(
			'group' => 'messages',
			'en'    => 'Failed to update profile.',
			'ka'    => 'პროფილის განახლება ვერ მოხერხდა.',
			'ru'    => 'Не удалось обновить профиль.',
		),
		'messages.invalid_username_or_password' => array(
			'group' => 'messages',
			'en'    => 'Invalid username or password.',
			'ka'    => 'არასწორი მომხმარებლის სახელი ან პაროლი.',
			'ru'    => 'Неверное имя пользователя или пароль.',
		),
		'messages.new_contact_message_from_website' => array(
			'group' => 'messages',
			'en'    => 'New contact message from website',
			'ka'    => 'ახალი კონტაქტის შეტყობინება საიტიდან',
			'ru'    => 'Новое сообщение с сайта',
		),
		'messages.new_password_must_be_at_least_6_characters' => array(
			'group' => 'messages',
			'en'    => 'New password must be at least 6 characters.',
			'ka'    => 'ახალი პაროლი უნდა შეიცავდეს მინიმუმ 6 სიმბოლოს.',
			'ru'    => 'Новый пароль должен содержать минимум 6 символов.',
		),
		'messages.no_videos_available_right_now' => array(
			'group' => 'messages',
			'en'    => 'No videos available right now.',
			'ka'    => 'ვიდეოები ამჟამად მიუწვდომელია.',
			'ru'    => 'Видео пока недоступны.',
		),
		'messages.no_videos_match_your_search' => array(
			'group' => 'messages',
			'en'    => 'No videos match your search.',
			'ka'    => 'ვიდეო ვერ მოიძებნა.',
			'ru'    => 'Видео не найдено.',
		),
		'messages.password_changed_successfully' => array(
			'group' => 'messages',
			'en'    => 'Password changed successfully!',
			'ka'    => 'პაროლი წარმატებით შეიცვალა!',
			'ru'    => 'Пароль успешно изменён!',
		),
		'messages.password_must_be_at_least_6_characters' => array(
			'group' => 'messages',
			'en'    => 'Password must be at least 6 characters.',
			'ka'    => 'პაროლი უნდა შეიცავდეს მინიმუმ 6 სიმბოლოს.',
			'ru'    => 'Пароль должен содержать минимум 6 символов.',
		),
		'messages.please_enter_a_description' => array(
			'group' => 'messages',
			'en'    => 'Please enter a description.',
			'ka'    => 'გთხოვთ შეიყვანოთ აღწერა.',
			'ru'    => 'Пожалуйста, введите описание.',
		),
		'messages.please_enter_a_phone_number' => array(
			'group' => 'messages',
			'en'    => 'Please enter a phone number.',
			'ka'    => 'გთხოვთ შეიყვანოთ ტელეფონის ნომერი.',
			'ru'    => 'Пожалуйста, введите номер телефона.',
		),
		'messages.please_enter_a_display_name' => array(
			'group' => 'messages',
			'en'    => 'Please enter a display name.',
			'ka'    => 'გთხოვთ შეიყვანოთ სახელი.',
			'ru'    => 'Пожалуйста, введите отображаемое имя.',
		),
		'messages.please_enter_a_product_name' => array(
			'group' => 'messages',
			'en'    => 'Please enter a product name.',
			'ka'    => 'გთხოვთ შეიყვანოთ პროდუქტის სახელი.',
			'ru'    => 'Пожалуйста, введите название товара.',
		),
		'messages.please_enter_a_valid_email_address' => array(
			'group' => 'messages',
			'en'    => 'Please enter a valid email address.',
			'ka'    => 'გთხოვთ შეიყვანოთ სწორი ელფოსტის მისამართი.',
			'ru'    => 'Пожалуйста, введите корректный адрес эл. почты.',
		),
		'messages.please_enter_a_valid_price' => array(
			'group' => 'messages',
			'en'    => 'Please enter a valid price.',
			'ka'    => 'გთხოვთ შეიყვანოთ სწორი ფასი.',
			'ru'    => 'Пожалуйста, введите корректную цену.',
		),
		'messages.please_fill_in_all_fields' => array(
			'group' => 'messages',
			'en'    => 'Please fill in all fields.',
			'ka'    => 'გთხოვთ შეავსოთ ყველა ველი.',
			'ru'    => 'Пожалуйста, заполните все поля.',
		),
		'messages.please_fill_in_all_required_fields' => array(
			'group' => 'messages',
			'en'    => 'Please fill in all required fields.',
			'ka'    => 'გთხოვთ შეავსოთ ყველა აუცილებელი ველი.',
			'ru'    => 'Пожалуйста, заполните все обязательные поля.',
		),
		'messages.product_added_successfully_it_will_be_visibl' => array(
			'group' => 'messages',
			'en'    => 'Product added successfully! It will be visible after approval.',
			'ka'    => 'პროდუქტი წარმატებით დაემატა! ის ხილული გახდება დამტკიცების შემდეგ.',
			'ru'    => 'Товар успешно добавлен! Он появится после проверки.',
		),
		'messages.profile_updated_successfully' => array(
			'group' => 'messages',
			'en'    => 'Profile updated successfully!',
			'ka'    => 'პროფილი წარმატებით განახლდა!',
			'ru'    => 'Профиль успешно обновлён!',
		),
		'messages.registration_completed_successfully' => array(
			'group' => 'messages',
			'en'    => 'Registration completed successfully!',
			'ka'    => 'რეგისტრაცია წარმატებით დასრულდა!',
			'ru'    => 'Регистрация успешно завершена!',
		),
		'messages.registration_failed_please_try_again_later' => array(
			'group' => 'messages',
			'en'    => 'Registration failed. Please try again later.',
			'ka'    => 'რეგისტრაცია ვერ მოხერხდა. სცადეთ მოგვიანებით.',
			'ru'    => 'Регистрация не удалась. Повторите попытку позже.',
		),
		'messages.search_videos' => array(
			'group' => 'messages',
			'en'    => 'Search videos...',
			'ka'    => 'ძებნა ვიდეოებში...',
			'ru'    => 'Поиск видео...',
		),
		'messages.security_check_failed' => array(
			'group' => 'messages',
			'en'    => 'Security check failed.',
			'ka'    => 'უსაფრთხოების შემოწმება ვერ მოხერხდა.',
			'ru'    => 'Проверка безопасности не пройдена.',
		),
		'messages.set_the_youtube_api_key_under_settings_youtu' => array(
			'group' => 'messages',
			'en'    => 'Set the YouTube API key under Settings → YouTube Videos.',
			'ka'    => 'დააყენეთ YouTube API გასაღები აქ: Settings → YouTube Videos.',
			'ru'    => 'Задайте ключ YouTube API в разделе Настройки → YouTube Videos.',
		),
		'messages.successfully_logged_in' => array(
			'group' => 'messages',
			'en'    => 'Successfully logged in!',
			'ka'    => 'წარმატებით შეხვედით სისტემაში!',
			'ru'    => 'Вы успешно вошли в систему!',
		),
		'messages.this_email_is_already_registered' => array(
			'group' => 'messages',
			'en'    => 'This email is already registered.',
			'ka'    => 'ეს ელფოსტა უკვე რეგისტრირებულია.',
			'ru'    => 'Этот email уже зарегистрирован.',
		),
		'messages.this_username_is_already_taken' => array(
			'group' => 'messages',
			'en'    => 'This username is already taken.',
			'ka'    => 'ეს მომხმარებლის სახელი უკვე დაკავებულია.',
			'ru'    => 'Это имя пользователя уже занято.',
		),
		'messages.username_must_be_at_least_3_characters' => array(
			'group' => 'messages',
			'en'    => 'Username must be at least 3 characters.',
			'ka'    => 'მომხმარებლის სახელი უნდა შეიცავდეს მინიმუმ 3 სიმბოლოს.',
			'ru'    => 'Имя пользователя должно содержать минимум 3 символа.',
		),
		'messages.you_must_be_logged_in' => array(
			'group' => 'messages',
			'en'    => 'You must be logged in.',
			'ka'    => 'ავტორიზაცია აუცილებელია.',
			'ru'    => 'Необходимо войти в систему.',
		),
		'messages.your_message_has_been_sent_successfully' => array(
			'group' => 'messages',
			'en'    => 'Your message has been sent successfully!',
			'ka'    => 'თქვენი შეტყობინება წარმატებით გაიგზავნა!',
			'ru'    => 'Ваше сообщение успешно отправлено!',
		),

		/* ---- js ---- */
		'js.an_error_occurred_please_try_again_later' => array(
			'group' => 'js',
			'en'    => 'An error occurred. Please try again later.',
			'ka'    => 'დაფიქსირდა შეცდომა. სცადეთ მოგვიანებით.',
			'ru'    => 'Произошла ошибка. Повторите попытку позже.',
		),
		'js.image_must_be_less_than_5mb' => array(
			'group' => 'js',
			'en'    => 'Image must be less than 5MB.',
			'ka'    => 'სურათი უნდა იყოს 5MB-ზე ნაკლები.',
			'ru'    => 'Изображение должно быть меньше 5 МБ.',
		),
		'js.maximum_5_gallery_images_allowed' => array(
			'group' => 'js',
			'en'    => 'Maximum 5 gallery images allowed.',
			'ka'    => 'მაქსიმუმ 5 გალერეის სურათია დაშვებული.',
			'ru'    => 'Допускается максимум 5 изображений галереи.',
		),
		'js.medium' => array(
			'group' => 'js',
			'en'    => 'Medium',
			'ka'    => 'საშუალო',
			'ru'    => 'Средний',
		),
		'js.passwords_do_not_match' => array(
			'group' => 'js',
			'en'    => 'Passwords do not match.',
			'ka'    => 'პაროლები არ ემთხვევა.',
			'ru'    => 'Пароли не совпадают.',
		),
		'js.please_enter_your_current_password' => array(
			'group' => 'js',
			'en'    => 'Please enter your current password.',
			'ka'    => 'გთხოვთ შეიყვანოთ მიმდინარე პაროლი.',
			'ru'    => 'Пожалуйста, введите текущий пароль.',
		),
		'js.please_enter_your_password' => array(
			'group' => 'js',
			'en'    => 'Please enter your password.',
			'ka'    => 'გთხოვთ შეიყვანოთ პაროლი.',
			'ru'    => 'Пожалуйста, введите пароль.',
		),
		'js.please_enter_your_username_or_email' => array(
			'group' => 'js',
			'en'    => 'Please enter your username or email.',
			'ka'    => 'გთხოვთ შეიყვანოთ მომხმარებლის სახელი ან ელფოსტა.',
			'ru'    => 'Пожалуйста, введите имя пользователя или email.',
		),
		'js.please_select_an_image_file' => array(
			'group' => 'js',
			'en'    => 'Please select an image file.',
			'ka'    => 'გთხოვთ აირჩიოთ სურათის ფაილი.',
			'ru'    => 'Пожалуйста, выберите файл изображения.',
		),
		'js.please_upload_a_main_image' => array(
			'group' => 'js',
			'en'    => 'Please upload a main image.',
			'ka'    => 'გთხოვთ ატვირთოთ მთავარი სურათი.',
			'ru'    => 'Пожалуйста, загрузите главное изображение.',
		),
		'js.something_went_wrong_please_try_again_later' => array(
			'group' => 'js',
			'en'    => 'Something went wrong. Please try again later.',
			'ka'    => 'დაფიქსირდა შეცდომა. სცადეთ მოგვიანებით.',
			'ru'    => 'Что-то пошло не так. Повторите попытку позже.',
		),
		'js.strong' => array(
			'group' => 'js',
			'en'    => 'Strong',
			'ka'    => 'ძლიერი',
			'ru'    => 'Сильный',
		),
		'js.weak' => array(
			'group' => 'js',
			'en'    => 'Weak',
			'ka'    => 'სუსტი',
			'ru'    => 'Слабый',
		),

		/* ---- misc ---- */
		'misc.page_not_found_title' => array(
			'group' => 'misc',
			'en'    => 'Oops! That page can&rsquo;t be found.',
			'ka'    => 'სამწუხაროდ, ეს გვერდი ვერ მოიძებნა.',
			'ru'    => 'Упс! Такая страница не найдена.',
		),
		'misc.page_not_found_text' => array(
			'group' => 'misc',
			'en'    => 'It looks like nothing was found at this location. Maybe try one of the links below or a search?',
			'ka'    => 'ამ მისამართზე ვერაფერი მოიძებნა. სცადეთ ქვემოთ მოცემული ბმულები ან ძებნა.',
			'ru'    => 'По этому адресу ничего не найдено. Попробуйте ссылки ниже или поиск.',
		),
		'misc.most_used_categories' => array(
			'group' => 'misc',
			'en'    => 'Most Used Categories',
			'ka'    => 'ყველაზე ხშირი კატეგორიები',
			'ru'    => 'Популярные категории',
		),
		'misc.try_monthly_archives' => array(
			'group' => 'misc',
			'en'    => 'Try looking in the monthly archives. %1$s',
			'ka'    => 'სცადეთ თვიურ არქივებში ძებნა. %1$s',
			'ru'    => 'Попробуйте поискать в архивах по месяцам. %1$s',
		),
		'misc.one_thought_on' => array(
			'group' => 'misc',
			'en'    => 'One thought on &ldquo;%1$s&rdquo;',
			'ka'    => 'ერთი კომენტარი: „%1$s“',
			'ru'    => 'Один комментарий к «%1$s»',
		),
		'misc.comments_closed' => array(
			'group' => 'misc',
			'en'    => 'Comments are closed.',
			'ka'    => 'კომენტარები დახურულია.',
			'ru'    => 'Комментарии закрыты.',
		),
		'misc.pages' => array(
			'group' => 'misc',
			'en'    => 'Pages:',
			'ka'    => 'გვერდები:',
			'ru'    => 'Страницы:',
		),
		'misc.edit_item' => array(
			'group' => 'misc',
			'en'    => 'Edit <span class="screen-reader-text">%s</span>',
			'ka'    => 'რედაქტირება <span class="screen-reader-text">%s</span>',
			'ru'    => 'Редактировать <span class="screen-reader-text">%s</span>',
		),
		'misc.posted_on' => array(
			'group' => 'misc',
			'en'    => 'Posted on %s',
			'ka'    => 'გამოქვეყნდა %s',
			'ru'    => 'Опубликовано %s',
		),
		'misc.by_author' => array(
			'group' => 'misc',
			'en'    => 'by %s',
			'ka'    => 'ავტორი: %s',
			'ru'    => 'автор: %s',
		),
		'misc.posted_in' => array(
			'group' => 'misc',
			'en'    => 'Posted in %1$s',
			'ka'    => 'კატეგორია: %1$s',
			'ru'    => 'Рубрика: %1$s',
		),
		'misc.tagged' => array(
			'group' => 'misc',
			'en'    => 'Tagged %1$s',
			'ka'    => 'იარლიყები: %1$s',
			'ru'    => 'Метки: %1$s',
		),
		'misc.leave_a_comment' => array(
			'group' => 'misc',
			'en'    => 'Leave a Comment<span class="screen-reader-text"> on %s</span>',
			'ka'    => 'დატოვეთ კომენტარი<span class="screen-reader-text"> — %s</span>',
			'ru'    => 'Оставить комментарий<span class="screen-reader-text"> к %s</span>',
		),
		'misc.search_results_for' => array(
			'group' => 'misc',
			'en'    => 'Search Results for: %s',
			'ka'    => 'ძებნის შედეგები: %s',
			'ru'    => 'Результаты поиска: %s',
		),
		'misc.previous_label' => array(
			'group' => 'misc',
			'en'    => 'Previous:',
			'ka'    => 'წინა:',
			'ru'    => 'Предыдущая:',
		),
		'misc.next_label' => array(
			'group' => 'misc',
			'en'    => 'Next:',
			'ka'    => 'შემდეგი:',
			'ru'    => 'Следующая:',
		),
		'misc.nothing_found' => array(
			'group' => 'misc',
			'en'    => 'Nothing Found',
			'ka'    => 'ვერაფერი მოიძებნა',
			'ru'    => 'Ничего не найдено',
		),
		'misc.ready_to_publish' => array(
			'group' => 'misc',
			'en'    => 'Ready to publish your first post? <a href="%1$s">Get started here</a>.',
			'ka'    => 'მზად ხართ პირველი პოსტისთვის? <a href="%1$s">დაიწყეთ აქ</a>.',
			'ru'    => 'Готовы опубликовать первую запись? <a href="%1$s">Начните здесь</a>.',
		),
		'misc.no_search_match' => array(
			'group' => 'misc',
			'en'    => 'Sorry, but nothing matched your search terms. Please try again with some different keywords.',
			'ka'    => 'სამწუხაროდ, თქვენს მოთხოვნას ვერაფერი დაემთხვა. სცადეთ სხვა საკვანძო სიტყვებით.',
			'ru'    => 'К сожалению, по вашему запросу ничего не найдено. Попробуйте другие ключевые слова.',
		),
		'misc.cant_find' => array(
			'group' => 'misc',
			'en'    => 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.',
			'ka'    => 'როგორც ჩანს, ვერ ვპოულობთ იმას, რასაც ეძებთ. სცადეთ ძებნა.',
			'ru'    => 'Похоже, мы не нашли то, что вы ищете. Возможно, поможет поиск.',
		),
		'misc.continue_reading' => array(
			'group' => 'misc',
			'en'    => 'Continue reading<span class="screen-reader-text"> "%s"</span>',
			'ka'    => 'სრულად<span class="screen-reader-text"> — "%s"</span>',
			'ru'    => 'Читать далее<span class="screen-reader-text"> — "%s"</span>',
		),
		'profile.edit' => array(
			'group' => 'profile',
			'en'    => 'Edit',
			'ka'    => 'რედაქტირება',
			'ru'    => 'Редактировать',
		),
		'profile.hide' => array(
			'group' => 'profile',
			'en'    => 'Hide',
			'ka'    => 'დამალვა',
			'ru'    => 'Скрыть',
		),
		'profile.show' => array(
			'group' => 'profile',
			'en'    => 'Show',
			'ka'    => 'გამოჩენა',
			'ru'    => 'Показать',
		),
		'profile.delete' => array(
			'group' => 'profile',
			'en'    => 'Delete',
			'ka'    => 'წაშლა',
			'ru'    => 'Удалить',
		),
		'profile.hidden' => array(
			'group' => 'profile',
			'en'    => 'Hidden',
			'ka'    => 'დამალული',
			'ru'    => 'Скрыт',
		),
		'profile.confirm_delete_product' => array(
			'group' => 'profile',
			'en'    => 'Are you sure you want to delete this product?',
			'ka'    => 'ნამდვილად გსურთ ამ პროდუქტის წაშლა?',
			'ru'    => 'Вы уверены, что хотите удалить этот товар?',
		),
		'add_product.edit_product' => array(
			'group' => 'add_product',
			'en'    => 'Edit Product',
			'ka'    => 'პროდუქტის რედაქტირება',
			'ru'    => 'Редактировать товар',
		),
		'add_product.update_the_details_of_your_product' => array(
			'group' => 'add_product',
			'en'    => 'Update the details of your product below.',
			'ka'    => 'შეცვალეთ პროდუქტის მონაცემები ქვემოთ.',
			'ru'    => 'Измените данные товара ниже.',
		),
		'messages.product_updated_successfully' => array(
			'group' => 'messages',
			'en'    => 'Product updated successfully.',
			'ka'    => 'პროდუქტი წარმატებით განახლდა.',
			'ru'    => 'Товар успешно обновлён.',
		),
		'messages.product_deleted' => array(
			'group' => 'messages',
			'en'    => 'Product deleted.',
			'ka'    => 'პროდუქტი წაიშალა.',
			'ru'    => 'Товар удалён.',
		),
		'messages.product_hidden' => array(
			'group' => 'messages',
			'en'    => 'Product hidden. It is no longer visible on the site.',
			'ka'    => 'პროდუქტი დაიმალა და საიტზე აღარ ჩანს.',
			'ru'    => 'Товар скрыт и больше не виден на сайте.',
		),
		'messages.product_visible' => array(
			'group' => 'messages',
			'en'    => 'Product is visible on the site again.',
			'ka'    => 'პროდუქტი კვლავ ჩანს საიტზე.',
			'ru'    => 'Товар снова виден на сайте.',
		),
		'messages.product_not_found_or_no_permission' => array(
			'group' => 'messages',
			'en'    => 'Product not found, or you do not have permission to change it.',
			'ka'    => 'პროდუქტი ვერ მოიძებნა ან მისი შეცვლის უფლება არ გაქვთ.',
			'ru'    => 'Товар не найден или у вас нет прав на его изменение.',
		),
		'seo.home_title' => array(
			'group' => 'seo',
			'en'    => 'Firearms, Optics & Accessories Store in Georgia',
			'ka'    => 'იარაღის, ოპტიკისა და აქსესუარების მაღაზია საქართველოში',
			'ru'    => 'Магазин оружия, оптики и аксессуаров в Грузии',
		),
		'seo.home_desc' => array(
			'group' => 'seo',
			'en'    => 'Rifles, pistols, shotguns, optics and accessories in Georgia. Browse new and used listings, compare specs and contact the seller on MyGun.ge.',
			'ka'    => 'თოფები, პისტოლეტები, ოპტიკა და აქსესუარები საქართველოში. დაათვალიერეთ ახალი და მეორადი განცხადებები, შეადარეთ მახასიათებლები და დაუკავშირდით გამყიდველს MyGun.ge-ზე.',
			'ru'    => 'Винтовки, пистолеты, ружья, оптика и аксессуары в Грузии. Новые и б/у объявления, характеристики и связь с продавцом на MyGun.ge.',
		),
		'seo.shop_desc' => array(
			'group' => 'seo',
			'en'    => 'All firearms, optics and accessories on MyGun.ge. Filter by category, caliber, action type, condition and price.',
			'ka'    => 'ყველა იარაღი, ოპტიკა და აქსესუარი MyGun.ge-ზე. გაფილტრეთ კატეგორიის, კალიბრის, მექანიზმის, მდგომარეობის და ფასის მიხედვით.',
			'ru'    => 'Всё оружие, оптика и аксессуары на MyGun.ge. Фильтр по категории, калибру, типу механизма, состоянию и цене.',
		),
		'seo.contact_desc' => array(
			'group' => 'seo',
			'en'    => 'Contact MyGun: address, phone, email and working hours. Send us a message and our team will reply.',
			'ka'    => 'დაუკავშირდით MyGun-ს: მისამართი, ტელეფონი, ელფოსტა და სამუშაო საათები. მოგვწერეთ და ჩვენი გუნდი გიპასუხებთ.',
			'ru'    => 'Свяжитесь с MyGun: адрес, телефон, email и часы работы. Напишите нам, и наша команда ответит.',
		),
		'seo.news_desc' => array(
			'group' => 'seo',
			'en'    => 'News, reviews and updates about firearms, optics and shooting in Georgia from MyGun.',
			'ka'    => 'სიახლეები, მიმოხილვები და განახლებები იარაღის, ოპტიკისა და სროლის შესახებ MyGun-ისგან.',
			'ru'    => 'Новости, обзоры и обновления об оружии, оптике и стрельбе в Грузии от MyGun.',
		),
		'seo.videos_desc' => array(
			'group' => 'seo',
			'en'    => 'Firearm reviews, optics tests and shooting videos from our channels.',
			'ka'    => 'იარაღის მიმოხილვები, ოპტიკის ტესტები და სროლის ვიდეოები ჩვენი არხებიდან.',
			'ru'    => 'Обзоры оружия, тесты оптики и видео о стрельбе с наших каналов.',
		),
		'seo.category_desc' => array(
			'group' => 'seo',
			'en'    => '%term%: prices, specifications and listings on MyGun.ge. Compare new and used items and contact the seller.',
			'ka'    => '%term%: ფასები, მახასიათებლები და განცხადებები MyGun.ge-ზე. შეადარეთ ახალი და მეორადი ნივთები და დაუკავშირდით გამყიდველს.',
			'ru'    => '%term%: цены, характеристики и объявления на MyGun.ge. Сравните новые и б/у товары и свяжитесь с продавцом.',
		),
		'shop.all_products_heading' => array(
			'group' => 'shop',
			'en'    => 'Firearms & accessories',
			'ka'    => 'იარაღი და აქსესუარები',
			'ru'    => 'Оружие и аксессуары',
		),
		'product.photo_credit' => array(
			'group' => 'product',
			'en'    => 'Photo',
			'ka'    => 'ფოტო',
			'ru'    => 'Фото',
		),
		'favorites.title' => array(
			'group' => 'favorites',
			'en'    => 'Favorites',
			'ka'    => 'ფავორიტები',
			'ru'    => 'Избранное',
		),
		'favorites.subtitle' => array(
			'group' => 'favorites',
			'en'    => 'Products you saved. Tap the heart to remove one.',
			'ka'    => 'შენახული პროდუქტები. წასაშლელად დააჭირე გულს.',
			'ru'    => 'Сохранённые товары. Нажмите на сердце, чтобы удалить.',
		),
		'favorites.add' => array(
			'group' => 'favorites',
			'en'    => 'Add to favorites',
			'ka'    => 'ფავორიტებში დამატება',
			'ru'    => 'В избранное',
		),
		'favorites.remove' => array(
			'group' => 'favorites',
			'en'    => 'Remove from favorites',
			'ka'    => 'ფავორიტებიდან წაშლა',
			'ru'    => 'Убрать из избранного',
		),
		'favorites.empty' => array(
			'group' => 'favorites',
			'en'    => 'You have no favorites yet. Tap the heart on any product to save it here.',
			'ka'    => 'ფავორიტები ჯერ არ გაქვს. დააჭირე გულს პროდუქტზე და აქ შეინახება.',
			'ru'    => 'В избранном пока пусто. Нажмите на сердце у товара, чтобы сохранить его здесь.',
		),
		'favorites.browse' => array(
			'group' => 'favorites',
			'en'    => 'Browse products',
			'ka'    => 'პროდუქტების ნახვა',
			'ru'    => 'Смотреть товары',
		),
		'my_products.title' => array(
			'group' => 'my_products',
			'en'    => 'My listings',
			'ka'    => 'ჩემი განცხადებები',
			'ru'    => 'Мои объявления',
		),
		'my_products.subtitle' => array(
			'group' => 'my_products',
			'en'    => 'Edit, hide or delete the products you have listed.',
			'ka'    => 'შეცვალეთ, დამალეთ ან წაშალეთ თქვენი განცხადებები.',
			'ru'    => 'Редактируйте, скрывайте или удаляйте свои объявления.',
		),
		'my_products.tab_all' => array(
			'group' => 'my_products',
			'en'    => 'All',
			'ka'    => 'ყველა',
			'ru'    => 'Все',
		),
		'my_products.tab_active' => array(
			'group' => 'my_products',
			'en'    => 'Active',
			'ka'    => 'აქტიური',
			'ru'    => 'Активные',
		),
		'my_products.tab_hidden' => array(
			'group' => 'my_products',
			'en'    => 'Hidden',
			'ka'    => 'დამალული',
			'ru'    => 'Скрытые',
		),
		'my_products.tab_other' => array(
			'group' => 'my_products',
			'en'    => 'Drafts & pending',
			'ka'    => 'დრაფტი და მოლოდინში',
			'ru'    => 'Черновики и на проверке',
		),
		'my_products.updated' => array(
			'group' => 'my_products',
			'en'    => 'Updated',
			'ka'    => 'განახლდა',
			'ru'    => 'Обновлено',
		),
		'my_products.no_price' => array(
			'group' => 'my_products',
			'en'    => 'No price',
			'ka'    => 'ფასი არ არის',
			'ru'    => 'Без цены',
		),
		'my_products.nothing_in_tab' => array(
			'group' => 'my_products',
			'en'    => 'No listings in this tab.',
			'ka'    => 'ამ ჩანართში განცხადება არ არის.',
			'ru'    => 'В этой вкладке нет объявлений.',
		),
		'my_products.profile_hint' => array(
			'group' => 'my_products',
			'en'    => 'See all your listings on one page: edit, hide or delete them.',
			'ka'    => 'ყველა განცხადება ერთ გვერდზე: რედაქტირება, დამალვა და წაშლა.',
			'ru'    => 'Все объявления на одной странице: редактирование, скрытие и удаление.',
		),
		'my_products.open' => array(
			'group' => 'my_products',
			'en'    => 'Open my listings',
			'ka'    => 'განცხადებების ნახვა',
			'ru'    => 'Открыть объявления',
		),
	);
	return $registry;
}

/**
 * Keys the front-end JavaScript needs handed to it via wp_localize_script().
 *
 * @return array<int,string>
 */
function mygun_strings_js_keys() {
	return array(
		'js.an_error_occurred_please_try_again_later',
		'js.image_must_be_less_than_5mb',
		'js.maximum_5_gallery_images_allowed',
		'js.medium',
		'js.passwords_do_not_match',
		'js.please_enter_your_current_password',
		'js.please_enter_your_password',
		'js.please_enter_your_username_or_email',
		'js.please_select_an_image_file',
		'js.please_upload_a_main_image',
		'js.something_went_wrong_please_try_again_later',
		'js.strong',
		'js.weak',
		'messages.failed_to_send_message_please_try_again_late',
		'messages.new_password_must_be_at_least_6_characters',
		'messages.password_must_be_at_least_6_characters',
		'messages.please_enter_a_description',
		'messages.please_enter_a_display_name',
		'messages.please_enter_a_phone_number',
		'messages.please_enter_a_product_name',
		'messages.please_enter_a_valid_email_address',
		'messages.please_enter_a_valid_price',
		'messages.please_fill_in_all_required_fields',
		'messages.username_must_be_at_least_3_characters',
		'messages.your_message_has_been_sent_successfully',
		'profile.confirm_delete_product',
		'profile.hide',
		'profile.show',
		'profile.hidden',
		'profile.published',
	);
}
