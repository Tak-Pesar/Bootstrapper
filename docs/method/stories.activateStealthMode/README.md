[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / activateStealthMode

# stories.activateStealthMode

Activates stories stealth mode, see here for more info

```tl
stories.activateStealthMode#57bbd166 flags:# past:flags.0?true future:flags.1?true = Updates;
```

* ID : `#57bbd166`
* Schema : API , Layer 233
* Added : [Layer 161](../../layer/161/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.activateStealthMode/](https://tl.liveproto.dev/method/stories.activateStealthMode/)
* Telegram docs : [core.telegram.org/method/stories.activateStealthMode](https://core.telegram.org/method/stories.activateStealthMode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `past` | `true` | Flag `flags.0` | Whether to erase views from any stories opened in the past stories\_stealth\_past\_period seconds , as specified by the client configuration |
| `future` | `true` | Flag `flags.1` | Whether to hide future story views for the next stories\_stealth\_future\_period seconds , as specified by the client configuration |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |

## Layer history

* [Layer 161](../../layer/161/README.md) : Added
