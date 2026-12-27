[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageEntityDiffDelete

# messageEntityDiffDelete

Represents an diff deletion: render it by simply underlining the specified section and coloring it in red, see here for more info on how to render diff entities

```tl
messageEntityDiffDelete#652c1c5 offset:int length:int = MessageEntity;
```

* ID : `#0652c1c5`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageEntityDiffDelete/](https://tl.liveproto.dev/constructor/messageEntityDiffDelete/)
* Telegram docs : [core.telegram.org/constructor/messageEntityDiffDelete](https://core.telegram.org/constructor/messageEntityDiffDelete)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `offset` | `int` | Required | Offset of message entity within message (in UTF-16 code units) |
| `length` | `int` | Required | Length of message entity within message (in UTF-16 code units) |

## Type

[`MessageEntity`](../../type/MessageEntity/README.md)

Other constructors of this type : [`messageEntityUnknown`](../../constructor/messageEntityUnknown/README.md) , [`messageEntityMention`](../../constructor/messageEntityMention/README.md) , [`messageEntityHashtag`](../../constructor/messageEntityHashtag/README.md) , [`messageEntityBotCommand`](../../constructor/messageEntityBotCommand/README.md) , [`messageEntityUrl`](../../constructor/messageEntityUrl/README.md) , [`messageEntityEmail`](../../constructor/messageEntityEmail/README.md) , [`messageEntityBold`](../../constructor/messageEntityBold/README.md) , [`messageEntityItalic`](../../constructor/messageEntityItalic/README.md) , [`messageEntityCode`](../../constructor/messageEntityCode/README.md) , [`messageEntityPre`](../../constructor/messageEntityPre/README.md) , [`messageEntityTextUrl`](../../constructor/messageEntityTextUrl/README.md) , [`messageEntityMentionName`](../../constructor/messageEntityMentionName/README.md) , [`inputMessageEntityMentionName`](../../constructor/inputMessageEntityMentionName/README.md) , [`messageEntityPhone`](../../constructor/messageEntityPhone/README.md) , [`messageEntityCashtag`](../../constructor/messageEntityCashtag/README.md) , [`messageEntityUnderline`](../../constructor/messageEntityUnderline/README.md) , [`messageEntityStrike`](../../constructor/messageEntityStrike/README.md) , [`messageEntityBankCard`](../../constructor/messageEntityBankCard/README.md) , [`messageEntitySpoiler`](../../constructor/messageEntitySpoiler/README.md) , [`messageEntityCustomEmoji`](../../constructor/messageEntityCustomEmoji/README.md) , [`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md) , [`messageEntityFormattedDate`](../../constructor/messageEntityFormattedDate/README.md) , [`messageEntityDiffInsert`](../../constructor/messageEntityDiffInsert/README.md) , [`messageEntityDiffReplace`](../../constructor/messageEntityDiffReplace/README.md) , [`messageEntityTonAddress`](../../constructor/messageEntityTonAddress/README.md)

## Related

[`messageEntityDiffInsert`](../../constructor/messageEntityDiffInsert/README.md) , [`messageEntityDiffReplace`](../../constructor/messageEntityDiffReplace/README.md) , [`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md) , [`messageEntityBold`](../../constructor/messageEntityBold/README.md) , [`messageEntityCashtag`](../../constructor/messageEntityCashtag/README.md) , [`messageEntityCode`](../../constructor/messageEntityCode/README.md) , [`messageEntityEmail`](../../constructor/messageEntityEmail/README.md) , [`messageEntityHashtag`](../../constructor/messageEntityHashtag/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
