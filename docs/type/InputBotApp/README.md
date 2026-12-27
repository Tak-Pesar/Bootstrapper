[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputBotApp

# InputBotApp

Used to fetch information about a direct link Mini App

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputBotApp/](https://tl.liveproto.dev/type/InputBotApp/)
* Telegram docs : [core.telegram.org/type/InputBotApp](https://core.telegram.org/type/InputBotApp)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputBotAppID`](../../constructor/inputBotAppID/README.md) | `#a920bd7a` | Used to fetch information about a direct link Mini App by its ID |
| [`inputBotAppShortName`](../../constructor/inputBotAppShortName/README.md) | `#908c0407` | Used to fetch information about a direct link Mini App by its short name |

## Signature

```tl
inputBotAppID#a920bd7a id:long access_hash:long = InputBotApp;
inputBotAppShortName#908c0407 bot_id:InputUser short_name:string = InputBotApp;
```

## Used by

### Accepted by 2

[`messages.getBotApp`](../../method/messages.getBotApp/README.md) , [`messages.requestAppWebView`](../../method/messages.requestAppWebView/README.md)

## Layer history

* [Layer 154](../../layer/154/README.md) : Added
