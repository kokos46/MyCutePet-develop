#
from aiogram.types import ReplyKeyboardMarkup,KeyboardButton
main = ReplyKeyboardMarkup(keyboard=[

    [KeyboardButton(text="Состояние питомца"), KeyboardButton(text="Мои данные")],
    [KeyboardButton(text="Команды"), KeyboardButton(text="Контактная информация")],
    [KeyboardButton(text="Настройки")]

],
    input_field_placeholder="Выберите нужный пункт или напишите комманду..."


)
backer =  ReplyKeyboardMarkup(keyboard=[

    [KeyboardButton(text="Главная")],

],
    input_field_placeholder="Напишите что-нибудь."


)
