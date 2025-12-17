<?php
error_reporting(E_ALL);

const CATALOG_ITEM_ADD_OK = "Товар добавлен в каталог";
const CATALOG_ITEM_ADD_ERROR = "Ошибка при добавлении товара в каталог";
const CATALOG_SHOW_ERROR = "Ошибка при показе каталога";
const CATALOG_SHOW_EMPTY = "В каталоге ничего нет";

const BASKET_ITEM_ADD_OK = "Товар добавлен в Вашу корзину";
const BASKET_ITEM_ADD_ERROR = "Ошибка при добавлении товара в Вашу корзину";
const BASKET_SHOW_ERROR = "Не удалось загрузить содержимое Вашей корзины :(";
const BASKET_SHOW_EMPTY = "В вашей корзине пока нет товаров.";
const BASKET_ITEM_REMOVED_OK = "Товар удален из Вашей корзины";
const BASKET_ITEM_REMOVED_ERROR = "Ошибка при удалении товара из корзины";

const ORDER_SAVED_OK = "Заказ оформлен";
const ORDER_SAVED_ERROR = "Ошибка при оформлении заказа";
const ORDERS_SHOW_EMPTY = "Заказов еще нет";
const ORDERS_SHOW_ERROR = "Ошибка при показе заказов";

const USER_ADD_DUBLICATE = "Пользователь с таким именем уже существует";
const USER_ADD_OK = "Пользователь создан";
const USER_ADD_ERROR = "Ошибка при создании пользователя";

const USER_LOGIN_ERROR = "Логин или пароль набраны неверно";

require_once 'core/init.php';

require_once 'app/__header.php';
require_once 'app/__router.php';
require_once 'app/__footer.php';
