[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageEntityMentionName

# messageEntityMentionName

Message entity representing a user mention: for creating a mention use [inputMessageEntityMentionName](../../constructor/inputMessageEntityMentionName/README.md)

```tl
messageEntityMentionName#dc7b1140 offset:int length:int user_id:long = MessageEntity;
```

* ID : `#dc7b1140`
* Schema : API , Layer 233
* Added : [Layer 52](../../layer/52/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageEntityMentionName/](https://tl.liveproto.dev/constructor/messageEntityMentionName/)
* Telegram docs : [core.telegram.org/constructor/messageEntityMentionName](https://core.telegram.org/constructor/messageEntityMentionName)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `offset` | `int` | Required | Offset of message entity within message (in UTF-16 code units) |
| `length` | `int` | Required | Length of message entity within message (in UTF-16 code units) |
| `user_id` | `long` | Required | Identifier of the user that was mentioned |

## Type

[`MessageEntity`](../../type/MessageEntity/README.md)

Other constructors of this type : [`messageEntityUnknown`](../../constructor/messageEntityUnknown/README.md) , [`messageEntityMention`](../../constructor/messageEntityMention/README.md) , [`messageEntityHashtag`](../../constructor/messageEntityHashtag/README.md) , [`messageEntityBotCommand`](../../constructor/messageEntityBotCommand/README.md) , [`messageEntityUrl`](../../constructor/messageEntityUrl/README.md) , [`messageEntityEmail`](../../constructor/messageEntityEmail/README.md) , [`messageEntityBold`](../../constructor/messageEntityBold/README.md) , [`messageEntityItalic`](../../constructor/messageEntityItalic/README.md) , [`messageEntityCode`](../../constructor/messageEntityCode/README.md) , [`messageEntityPre`](../../constructor/messageEntityPre/README.md) , [`messageEntityTextUrl`](../../constructor/messageEntityTextUrl/README.md) , [`inputMessageEntityMentionName`](../../constructor/inputMessageEntityMentionName/README.md) , [`messageEntityPhone`](../../constructor/messageEntityPhone/README.md) , [`messageEntityCashtag`](../../constructor/messageEntityCashtag/README.md) , [`messageEntityUnderline`](../../constructor/messageEntityUnderline/README.md) , [`messageEntityStrike`](../../constructor/messageEntityStrike/README.md) , [`messageEntityBankCard`](../../constructor/messageEntityBankCard/README.md) , [`messageEntitySpoiler`](../../constructor/messageEntitySpoiler/README.md) , [`messageEntityCustomEmoji`](../../constructor/messageEntityCustomEmoji/README.md) , [`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md) , [`messageEntityFormattedDate`](../../constructor/messageEntityFormattedDate/README.md) , [`messageEntityDiffInsert`](../../constructor/messageEntityDiffInsert/README.md) , [`messageEntityDiffReplace`](../../constructor/messageEntityDiffReplace/README.md) , [`messageEntityDiffDelete`](../../constructor/messageEntityDiffDelete/README.md) , [`messageEntityTonAddress`](../../constructor/messageEntityTonAddress/README.md)

## Related

[`inputMessageEntityMentionName`](../../constructor/inputMessageEntityMentionName/README.md) , [`messageEntityMention`](../../constructor/messageEntityMention/README.md) , [`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md) , [`messageEntityBold`](../../constructor/messageEntityBold/README.md) , [`messageEntityCashtag`](../../constructor/messageEntityCashtag/README.md) , [`messageEntityCode`](../../constructor/messageEntityCode/README.md) , [`messageEntityEmail`](../../constructor/messageEntityEmail/README.md) , [`messageEntityHashtag`](../../constructor/messageEntityHashtag/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 52](../../layer/52/README.md) : Added
