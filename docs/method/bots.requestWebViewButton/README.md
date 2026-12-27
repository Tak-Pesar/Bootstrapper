[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / requestWebViewButton

# bots.requestWebViewButton

Bots may use this method to prepare a peer request button for a Mini App, see here for more info

```tl
bots.requestWebViewButton#31a2a35e user_id:InputUser button:KeyboardButton = bots.RequestedButton;
```

* ID : `#31a2a35e`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.requestWebViewButton/](https://tl.liveproto.dev/method/bots.requestWebViewButton/)
* Telegram docs : [core.telegram.org/method/bots.requestWebViewButton](https://core.telegram.org/method/bots.requestWebViewButton)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user that will use the prepared button in the Mini App |
| `button` | [`KeyboardButton`](../../type/KeyboardButton/README.md) | Required | The button to prepare, an inputKeyboardButtonRequestPeer of any [RequestPeerType](../../type/RequestPeerType/README.md) |

## Result

[`bots.RequestedButton`](../../type/bots.RequestedButton/README.md)

Constructors that can be returned : [`bots.requestedButton`](../../constructor/bots.requestedButton/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BUTTON_INVALID` | The specified button is invalid |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`bots.getRequestedWebViewButton`](../../method/bots.getRequestedWebViewButton/README.md) , [`bots.invokeWebViewCustomMethod`](../../method/bots.invokeWebViewCustomMethod/README.md) , [`bots.getBotMenuButton`](../../method/bots.getBotMenuButton/README.md) , [`bots.setBotMenuButton`](../../method/bots.setBotMenuButton/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
