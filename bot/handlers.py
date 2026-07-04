from http.client import responses

from aiogram.filters import CommandStart,Command
from aiogram import F,Router, types
import requests
import keyboards as kb
router_bot = Router()


# /start и стартеры
@router_bot.message(CommandStart())
async def start(message: types.Message, command: CommandStart):
    user_id = message.from_user.id
    username = message.from_user.username
    print(username, "запустил бота")
    ref_link = f"https://t.me/RPSpet_bot?start=ref_{user_id}"
    # Обработка реферальной ссылки
    if command.args and command.args.startswith("ref_"):
        referrer_id = int(command.args.split("_")[1])
        if user_id != referrer_id:
            response = requests.post(
                'http://127.0.0.1:8000/api/users/',
                json={'telegram_id': user_id, "ref": True, "ref_id": referrer_id},
                headers={'Content-Type': 'application/json'}
            )
            await message.answer(f"Вы пришли по реферальной ссылке от другого пользователя🏷.")
            await message.answer(f'Вот ваша персональная реферальная ссылка <a href="https://t.me/RPSpet_bot?start=ref_{user_id}">MyCutePet</a> .'
                                 f"\nМожете переслать ее своим друзям и получить за это приятные бонусы")
        else:
            await message.answer("Нельзя пригласить самого себя 😅")
    else:
        # Проверка на регистрацию
        check_user = requests.get(f'http://127.0.0.1:8000/users/tg?id={user_id}')
        user_data = check_user.json()

        if 'error' in user_data:

            response = requests.post(
                'http://127.0.0.1:8000/api/user/',
                json={'telegram_id': user_id, "ref": False, "ref_id": 0},
                headers={'Content-Type': 'application/json'}
            )
            await message.answer("Привет! Ты зарегистрирован в игре MyCutePet 🐾", reply_markup=kb.main)
            await message.answer("Удачи в выращивании питомца!")
        else:
            await message.answer("У тебя уже есть питомец!👌", reply_markup=kb.main)






# /info
@router_bot.message(Command('info') )
@router_bot.message(F.text == "Мои данные")
async def send_info(message: types.Message):
    id_user = message.from_user.id
    response = requests.get(f"http://127.0.0.1:8000/api/user/get/tg?id={id_user}", headers= {"ngrok-skip-browser-warning": "any-value", "Content-Type":"application/json"})
    user_data = response.json()
    await message.answer("Привет! Сейчас ты узнаешь информацию о себе!!!\n(🔒данная информация не передается третьим лицам🔒)")
    await message.answer(f'<b>Твой ID</b>: {user_data["id"]}'
                         f"\n<b>Твое имя:</b> {message.from_user.username}"
                         f"\n<b>Количство питомцев:</b> 1" # доработать  
                         f"\n<b>Твой статус:</b> ДАННЫЙ ФУНКЦИОНАЛ В РАЗРАБОТКЕ "
                         f"\n<b>Количество кристаллов:</b> {user_data['coins']}"
                         f'\n<b>Вот ваша персональная реферальная ссылка</b> <a href="https://t.me/RPSpet_bot?start=ref_{message.from_user.id}">MyCutePet</a> '
                         )
    print(message.from_user.username," запустил info")

# /help
@router_bot.message(F.text == "Команды")
@router_bot.message(Command('help'))
async def send_help(message: types.Message):
    print(message.from_user.username, " запустил help")
    await message.answer("Для перехода в главное меню - нажмите  на /start")





#
# <b>Вопросы и предложения</b>: <a href="https://forms.gle/gVSx2BJYUaK7CAk7A">Формы</a>

@router_bot.message(F.text == "Контактная информация")
async def send_razrb2(message: types.Message):
    print(message.from_user.username, " запустил контактная информация")
    await message.answer("Это пункт Контактной информации")
    await message.answer(' <b>По вопросам и предложениям -</b>: @Whygsas\n\n<b>Наш Tg канал</b>: <a href="t.me/MyCutePetOfficial">Телеграм канал</a> \n\n'
                         )





# @router.message(F.text == "Погода")
# async def send_weather(message: types.Message, state: FSMContext):
#     print(message.from_user.username, " запустил Погода")
#     await message.answer("Это пункт Прогноза погоды")
#     await state.set_state(Set_weather.city)
#     await message.answer("Введите город или посёлок, погоду которого хотите узнать",
#                          reply_markup=kb.backer
#                          )
#
#
# @router.message(Set_weather.city)
# async def send_weather2(message: types.Message, state: FSMContext):
#     await state.update_data(city=message.text)
#     city = message.text
#     weather_info = get_weather(city)
#     await message.answer(weather_info)
#     await state.clear()




@router_bot.message(F.text == "Состояние питомца")
async def send_razrb(message: types.Message):
    id_user = message.from_user.id
    response = requests.get(f"http://127.0.0.1:8000/api/user/get/tg?id={id_user}", headers= {"ngrok-skip-browser-warning": "any-value", "Content-Type":"application/json"})
    user_data = response.json()
    print(user_data)
    response_pet = requests.get(f"http://127.0.0.1:8000/api/pets/get?id={user_data['pet_id']}", headers= {"ngrok-skip-browser-warning": "any-value", "Content-Type":"application/json"})
    print(user_data['pet_id'])
    pet_data = response_pet.json()
    await message.answer("Состояние вашего питомца:")
    await message.answer(f'<b>Имя питомца:</b> ДАННЫЙ ФУНКЦИОНАЛ В РАЗРАБОТКЕ'
                         f"\n<b>Уровень голода:</b> {pet_data['hunger']}"
                         f"\n<b>Уникальный ID питомца:</b> {pet_data['id']}"
                         f"\n<b>Состояние питомца:</b> {'спит' if pet_data['sleep'] else 'не спит' }"
                         )
    print(message.from_user.username," запустил Состояние питомца")


@router_bot.message(F.text == "Настройки")
async def send_razrb(message: types.Message):
    await message.answer("Это пункт для настройки бота под пользователя ")
    await message.answer("Функции которые вы включаете могут изменить ваше восприятие игрового процесса")
    await message.answer("Данная функция находится в разработке!"
                         )


