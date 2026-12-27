[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / businessWeeklyOpen

# businessWeeklyOpen

A time interval, indicating the opening hours of a business

```tl
businessWeeklyOpen#120b1ab9 start_minute:int end_minute:int = BusinessWeeklyOpen;
```

* ID : `#120b1ab9`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/businessWeeklyOpen/](https://tl.liveproto.dev/constructor/businessWeeklyOpen/)
* Telegram docs : [core.telegram.org/constructor/businessWeeklyOpen](https://core.telegram.org/constructor/businessWeeklyOpen)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `start_minute` | `int` | Required | Start minute in minutes of the week, 0 to 7\*24\*60 inclusively |
| `end_minute` | `int` | Required | End minute in minutes of the week, 1 to 8\*24\*60 inclusively (8 and not 7 because this allows to specify intervals that, for example, start on Sunday 21:00 and end on Monday 04:00 (6\*24\*60+21\*60 to 7\*24\*60+4\*60) without passing an invalid end\_minute \< start\_minute). See here for more info |

## Type

[`BusinessWeeklyOpen`](../../type/BusinessWeeklyOpen/README.md)

## Related

[`businessIntro`](../../constructor/businessIntro/README.md) , [`businessLocation`](../../constructor/businessLocation/README.md) , [`businessRecipients`](../../constructor/businessRecipients/README.md) , [`botBusinessConnection`](../../constructor/botBusinessConnection/README.md) , [`businessAwayMessage`](../../constructor/businessAwayMessage/README.md) , [`businessBotRecipients`](../../constructor/businessBotRecipients/README.md) , [`businessBotRights`](../../constructor/businessBotRights/README.md) , [`businessChatLink`](../../constructor/businessChatLink/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
