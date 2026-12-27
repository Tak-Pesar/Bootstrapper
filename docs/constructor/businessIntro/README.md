[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / businessIntro

# businessIntro

Telegram Business introduction

```tl
businessIntro#5a0a066d flags:# title:string description:string sticker:flags.0?Document = BusinessIntro;
```

* ID : `#5a0a066d`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/businessIntro/](https://tl.liveproto.dev/constructor/businessIntro/)
* Telegram docs : [core.telegram.org/constructor/businessIntro](https://core.telegram.org/constructor/businessIntro)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `title` | `string` | Required | Title of the introduction message (max intro\_title\_length\_limit UTF-8 characters) |
| `description` | `string` | Required | Profile introduction (max intro\_description\_length\_limit UTF-8 characters) |
| `sticker` | [`Document`](../../type/Document/README.md) | Optional `flags.0` | Optional introduction sticker |

## Type

[`BusinessIntro`](../../type/BusinessIntro/README.md)

## Related

[`inputBusinessIntro`](../../constructor/inputBusinessIntro/README.md) , [`businessLocation`](../../constructor/businessLocation/README.md) , [`businessRecipients`](../../constructor/businessRecipients/README.md) , [`botBusinessConnection`](../../constructor/botBusinessConnection/README.md) , [`businessAwayMessage`](../../constructor/businessAwayMessage/README.md) , [`businessBotRecipients`](../../constructor/businessBotRecipients/README.md) , [`businessBotRights`](../../constructor/businessBotRights/README.md) , [`businessChatLink`](../../constructor/businessChatLink/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
