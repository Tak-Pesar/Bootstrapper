[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BotMenuButton

# BotMenuButton

Indicates the action to execute when pressing the in-UI menu button for bots

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BotMenuButton/](https://tl.liveproto.dev/type/BotMenuButton/)
* Telegram docs : [core.telegram.org/type/BotMenuButton](https://core.telegram.org/type/BotMenuButton)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`botMenuButtonDefault`](../../constructor/botMenuButtonDefault/README.md) | `#7533a588` | Placeholder bot menu button never returned to users: see the docs for more info |
| [`botMenuButtonCommands`](../../constructor/botMenuButtonCommands/README.md) | `#4258c205` | Bot menu button that opens the bot command list when clicked |
| [`botMenuButton`](../../constructor/botMenuButton/README.md) | `#c7b57ce6` | Bot menu button that opens a web app when clicked |

## Signature

```tl
botMenuButtonDefault#7533a588 = BotMenuButton;
botMenuButtonCommands#4258c205 = BotMenuButton;
botMenuButton#c7b57ce6 text:string url:string = BotMenuButton;
```

## Used by

### Returned by 1

[`bots.getBotMenuButton`](../../method/bots.getBotMenuButton/README.md)

### Accepted by 1

[`bots.setBotMenuButton`](../../method/bots.setBotMenuButton/README.md)

### Contained in 2

[`botInfo`](../../constructor/botInfo/README.md) , [`updateBotMenuButton`](../../constructor/updateBotMenuButton/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
