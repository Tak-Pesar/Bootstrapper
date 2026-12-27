[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / getRequestedWebViewButton

# bots.getRequestedWebViewButton

Fetch the peer request button a bot prepared for a Mini App with [bots.requestWebViewButton](../../method/bots.requestWebViewButton/README.md), invoked when the Mini App emits a web\_app\_request\_chat event, see here for more info

```tl
bots.getRequestedWebViewButton#bf25b7f3 bot:InputUser webapp_req_id:string = KeyboardButton;
```

* ID : `#bf25b7f3`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.getRequestedWebViewButton/](https://tl.liveproto.dev/method/bots.getRequestedWebViewButton/)
* Telegram docs : [core.telegram.org/method/bots.getRequestedWebViewButton](https://core.telegram.org/method/bots.getRequestedWebViewButton)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot that owns the Mini App |
| `webapp_req_id` | `string` | Required | The Mini App request ID, taken from the web\_app\_request\_chat event's req\_id |

## Result

[`KeyboardButton`](../../type/KeyboardButton/README.md)

Constructors that can be returned : [`keyboardButton`](../../constructor/keyboardButton/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_ID_INVALID` | The specified bot ID is invalid |
| 400 | `WEBAPP_REQ_ID_INVALID` | The specified webapp\_req\_id is invalid |

## Related

[`bots.requestWebViewButton`](../../method/bots.requestWebViewButton/README.md) , [`bots.getBotMenuButton`](../../method/bots.getBotMenuButton/README.md) , [`bots.invokeWebViewCustomMethod`](../../method/bots.invokeWebViewCustomMethod/README.md) , [`bots.setBotMenuButton`](../../method/bots.setBotMenuButton/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
