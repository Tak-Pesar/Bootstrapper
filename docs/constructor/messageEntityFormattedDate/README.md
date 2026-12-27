[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageEntityFormattedDate

# messageEntityFormattedDate

Represents a specific point in time, rendered as specified here

```tl
messageEntityFormattedDate#904ac7c7 flags:# relative:flags.0?true short_time:flags.1?true long_time:flags.2?true short_date:flags.3?true long_date:flags.4?true day_of_week:flags.5?true offset:int length:int date:int = MessageEntity;
```

* ID : `#904ac7c7`
* Schema : API , Layer 233
* Added : [Layer 223](../../layer/223/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageEntityFormattedDate/](https://tl.liveproto.dev/constructor/messageEntityFormattedDate/)
* Telegram docs : [core.telegram.org/constructor/messageEntityFormattedDate](https://core.telegram.org/constructor/messageEntityFormattedDate)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `relative` | `true` | Flag `flags.0` | If set, render a relative date, see here for more info. Cannot be combined with any of the other flags |
| `short_time` | `true` | Flag `flags.1` | Renders the time in short format: hours and minutes, according to the user's locale settings; cannot be combined with long\_time |
| `long_time` | `true` | Flag `flags.2` | Renders the time in long format: hours, minutes, seconds and maybe timezone, according to the user's locale settings; cannot be combined with short\_time |
| `short_date` | `true` | Flag `flags.3` | Renders the time in short format: month, date, (and year, if different from the current one), all according the user's locale settings; cannot be combined with long\_date |
| `long_date` | `true` | Flag `flags.4` | Renders the time in long format: always month, date and year, all according the user's locale settings; cannot be combined with short\_date |
| `day_of_week` | `true` | Flag `flags.5` | Renders the day of the week according to the user's locale settings |
| `offset` | `int` | Required | Offset of message entity within message (in UTF-16 code units) |
| `length` | `int` | Required | Length of message entity within message (in UTF-16 code units) |
| `date` | `int` | Required | The date as a UNIX timestamp: the allowed value ranges from 0 to the current date plus 1098 days (time()+1098\*86400) |

## Type

[`MessageEntity`](../../type/MessageEntity/README.md)

Other constructors of this type : [`messageEntityUnknown`](../../constructor/messageEntityUnknown/README.md) , [`messageEntityMention`](../../constructor/messageEntityMention/README.md) , [`messageEntityHashtag`](../../constructor/messageEntityHashtag/README.md) , [`messageEntityBotCommand`](../../constructor/messageEntityBotCommand/README.md) , [`messageEntityUrl`](../../constructor/messageEntityUrl/README.md) , [`messageEntityEmail`](../../constructor/messageEntityEmail/README.md) , [`messageEntityBold`](../../constructor/messageEntityBold/README.md) , [`messageEntityItalic`](../../constructor/messageEntityItalic/README.md) , [`messageEntityCode`](../../constructor/messageEntityCode/README.md) , [`messageEntityPre`](../../constructor/messageEntityPre/README.md) , [`messageEntityTextUrl`](../../constructor/messageEntityTextUrl/README.md) , [`messageEntityMentionName`](../../constructor/messageEntityMentionName/README.md) , [`inputMessageEntityMentionName`](../../constructor/inputMessageEntityMentionName/README.md) , [`messageEntityPhone`](../../constructor/messageEntityPhone/README.md) , [`messageEntityCashtag`](../../constructor/messageEntityCashtag/README.md) , [`messageEntityUnderline`](../../constructor/messageEntityUnderline/README.md) , [`messageEntityStrike`](../../constructor/messageEntityStrike/README.md) , [`messageEntityBankCard`](../../constructor/messageEntityBankCard/README.md) , [`messageEntitySpoiler`](../../constructor/messageEntitySpoiler/README.md) , [`messageEntityCustomEmoji`](../../constructor/messageEntityCustomEmoji/README.md) , [`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md) , [`messageEntityDiffInsert`](../../constructor/messageEntityDiffInsert/README.md) , [`messageEntityDiffReplace`](../../constructor/messageEntityDiffReplace/README.md) , [`messageEntityDiffDelete`](../../constructor/messageEntityDiffDelete/README.md) , [`messageEntityTonAddress`](../../constructor/messageEntityTonAddress/README.md)

## Related

[`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md) , [`messageEntityBold`](../../constructor/messageEntityBold/README.md) , [`messageEntityCashtag`](../../constructor/messageEntityCashtag/README.md) , [`messageEntityCode`](../../constructor/messageEntityCode/README.md) , [`messageEntityEmail`](../../constructor/messageEntityEmail/README.md) , [`messageEntityHashtag`](../../constructor/messageEntityHashtag/README.md) , [`messageEntityItalic`](../../constructor/messageEntityItalic/README.md) , [`messageEntityMention`](../../constructor/messageEntityMention/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Added
