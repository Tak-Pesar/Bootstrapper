[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageEntityDiffInsert

# messageEntityDiffInsert

Represents an diff addition: render it by simply underlining the specified section and coloring it in green, see here for more info on how to render diff entities

```tl
messageEntityDiffInsert#71777116 offset:int length:int = MessageEntity;
```

* ID : `#71777116`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageEntityDiffInsert/](https://tl.liveproto.dev/constructor/messageEntityDiffInsert/)
* Telegram docs : [core.telegram.org/constructor/messageEntityDiffInsert](https://core.telegram.org/constructor/messageEntityDiffInsert)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `offset` | `int` | Required | Offset of message entity within message (in UTF-16 code units) |
| `length` | `int` | Required | Length of message entity within message (in UTF-16 code units) |

## Type

[`MessageEntity`](../../type/MessageEntity/README.md)

Other constructors of this type : [`messageEntityUnknown`](../../constructor/messageEntityUnknown/README.md) , [`messageEntityMention`](../../constructor/messageEntityMention/README.md) , [`messageEntityHashtag`](../../constructor/messageEntityHashtag/README.md) , [`messageEntityBotCommand`](../../constructor/messageEntityBotCommand/README.md) , [`messageEntityUrl`](../../constructor/messageEntityUrl/README.md) , [`messageEntityEmail`](../../constructor/messageEntityEmail/README.md) , [`messageEntityBold`](../../constructor/messageEntityBold/README.md) , [`messageEntityItalic`](../../constructor/messageEntityItalic/README.md) , [`messageEntityCode`](../../constructor/messageEntityCode/README.md) , [`messageEntityPre`](../../constructor/messageEntityPre/README.md) , [`messageEntityTextUrl`](../../constructor/messageEntityTextUrl/README.md) , [`messageEntityMentionName`](../../constructor/messageEntityMentionName/README.md) , [`inputMessageEntityMentionName`](../../constructor/inputMessageEntityMentionName/README.md) , [`messageEntityPhone`](../../constructor/messageEntityPhone/README.md) , [`messageEntityCashtag`](../../constructor/messageEntityCashtag/README.md) , [`messageEntityUnderline`](../../constructor/messageEntityUnderline/README.md) , [`messageEntityStrike`](../../constructor/messageEntityStrike/README.md) , [`messageEntityBankCard`](../../constructor/messageEntityBankCard/README.md) , [`messageEntitySpoiler`](../../constructor/messageEntitySpoiler/README.md) , [`messageEntityCustomEmoji`](../../constructor/messageEntityCustomEmoji/README.md) , [`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md) , [`messageEntityFormattedDate`](../../constructor/messageEntityFormattedDate/README.md) , [`messageEntityDiffReplace`](../../constructor/messageEntityDiffReplace/README.md) , [`messageEntityDiffDelete`](../../constructor/messageEntityDiffDelete/README.md) , [`messageEntityTonAddress`](../../constructor/messageEntityTonAddress/README.md)

## Related

[`messageEntityDiffDelete`](../../constructor/messageEntityDiffDelete/README.md) , [`messageEntityDiffReplace`](../../constructor/messageEntityDiffReplace/README.md) , [`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md) , [`messageEntityBold`](../../constructor/messageEntityBold/README.md) , [`messageEntityCashtag`](../../constructor/messageEntityCashtag/README.md) , [`messageEntityCode`](../../constructor/messageEntityCode/README.md) , [`messageEntityEmail`](../../constructor/messageEntityEmail/README.md) , [`messageEntityHashtag`](../../constructor/messageEntityHashtag/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
