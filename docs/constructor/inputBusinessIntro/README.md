[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBusinessIntro

# inputBusinessIntro

Telegram Business introduction

```tl
inputBusinessIntro#9c469cd flags:# title:string description:string sticker:flags.0?InputDocument = InputBusinessIntro;
```

* ID : `#09c469cd`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBusinessIntro/](https://tl.liveproto.dev/constructor/inputBusinessIntro/)
* Telegram docs : [core.telegram.org/constructor/inputBusinessIntro](https://core.telegram.org/constructor/inputBusinessIntro)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `title` | `string` | Required | Title of the introduction message |
| `description` | `string` | Required | Profile introduction |
| `sticker` | [`InputDocument`](../../type/InputDocument/README.md) | Optional `flags.0` | Optional introduction sticker |

## Type

[`InputBusinessIntro`](../../type/InputBusinessIntro/README.md)

## Related

[`businessIntro`](../../constructor/businessIntro/README.md) , [`inputBusinessRecipients`](../../constructor/inputBusinessRecipients/README.md) , [`inputBusinessAwayMessage`](../../constructor/inputBusinessAwayMessage/README.md) , [`inputBusinessBotRecipients`](../../constructor/inputBusinessBotRecipients/README.md) , [`inputBusinessChatLink`](../../constructor/inputBusinessChatLink/README.md) , [`inputBusinessGreetingMessage`](../../constructor/inputBusinessGreetingMessage/README.md) , [`inputInvoiceBusinessBotTransferStars`](../../constructor/inputInvoiceBusinessBotTransferStars/README.md) , [`businessLocation`](../../constructor/businessLocation/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
