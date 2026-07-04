#импортируемые библиотеки
from aiogram import Bot, Dispatcher
from aiogram.client.default import DefaultBotProperties
from aiogram.enums import ParseMode
import asyncio
import logging
import sys

from dotenv import load_dotenv
import os
sys.path.append(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))

from handlers import router_bot

load_dotenv()
token = os.getenv('API_TOKEN')
#объекты
bot = Bot(token=token, default=DefaultBotProperties(parse_mode=ParseMode.HTML))
dp = Dispatcher()
flag_pash = False

# ОЖИДАНИЕ
async def main():
    dp.include_router(router_bot)
    await dp.start_polling(bot)

# Запуск бота
if __name__ == "__main__":
    logging.basicConfig(level=logging.INFO)
    try:
        asyncio.run(main())
    except KeyboardInterrupt:
        print("BOT OFF")