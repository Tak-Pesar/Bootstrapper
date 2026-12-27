[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / getAccessSettings

# bots.getAccessSettings

Get the access restriction settings of a managed bot; can only be called by the manager bot

```tl
bots.getAccessSettings#213853a3 bot:InputUser = bots.AccessSettings;
```

* ID : `#213853a3`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.getAccessSettings/](https://tl.liveproto.dev/method/bots.getAccessSettings/)
* Telegram docs : [core.telegram.org/method/bots.getAccessSettings](https://core.telegram.org/method/bots.getAccessSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The managed bot whose access settings to retrieve |

## Result

[`bots.AccessSettings`](../../type/bots.AccessSettings/README.md)

Constructors that can be returned : [`bots.accessSettings`](../../constructor/bots.accessSettings/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`bots.editAccessSettings`](../../method/bots.editAccessSettings/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
