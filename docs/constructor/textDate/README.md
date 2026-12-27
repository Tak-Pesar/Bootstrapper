[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / textDate

# textDate

```tl
textDate#a5b45e2b flags:# relative:flags.0?true short_time:flags.1?true long_time:flags.2?true short_date:flags.3?true long_date:flags.4?true day_of_week:flags.5?true text:RichText date:int = RichText;
```

* ID : `#a5b45e2b`
* Schema : API , Layer 233
* Added : [Layer 227](../../layer/227/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/textDate/](https://tl.liveproto.dev/constructor/textDate/)
* Telegram docs : [core.telegram.org/constructor/textDate](https://core.telegram.org/constructor/textDate)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `relative` | `true` | Flag `flags.0` |  |
| `short_time` | `true` | Flag `flags.1` |  |
| `long_time` | `true` | Flag `flags.2` |  |
| `short_date` | `true` | Flag `flags.3` |  |
| `long_date` | `true` | Flag `flags.4` |  |
| `day_of_week` | `true` | Flag `flags.5` |  |
| `text` | [`RichText`](../../type/RichText/README.md) | Required |  |
| `date` | `int` | Required |  |

## Type

[`RichText`](../../type/RichText/README.md)

Other constructors of this type : [`textEmpty`](../../constructor/textEmpty/README.md) , [`textPlain`](../../constructor/textPlain/README.md) , [`textBold`](../../constructor/textBold/README.md) , [`textItalic`](../../constructor/textItalic/README.md) , [`textUnderline`](../../constructor/textUnderline/README.md) , [`textStrike`](../../constructor/textStrike/README.md) , [`textFixed`](../../constructor/textFixed/README.md) , [`textUrl`](../../constructor/textUrl/README.md) , [`textEmail`](../../constructor/textEmail/README.md) , [`textConcat`](../../constructor/textConcat/README.md) , [`textSubscript`](../../constructor/textSubscript/README.md) , [`textSuperscript`](../../constructor/textSuperscript/README.md) , [`textMarked`](../../constructor/textMarked/README.md) , [`textPhone`](../../constructor/textPhone/README.md) , [`textImage`](../../constructor/textImage/README.md) , [`textAnchor`](../../constructor/textAnchor/README.md) , [`textMath`](../../constructor/textMath/README.md) , [`textCustomEmoji`](../../constructor/textCustomEmoji/README.md) , [`textSpoiler`](../../constructor/textSpoiler/README.md) , [`textMention`](../../constructor/textMention/README.md) , [`textHashtag`](../../constructor/textHashtag/README.md) , [`textBotCommand`](../../constructor/textBotCommand/README.md) , [`textCashtag`](../../constructor/textCashtag/README.md) , [`textAutoUrl`](../../constructor/textAutoUrl/README.md) , [`textAutoEmail`](../../constructor/textAutoEmail/README.md) , [`textAutoPhone`](../../constructor/textAutoPhone/README.md) , [`textBankCard`](../../constructor/textBankCard/README.md) , [`textMentionName`](../../constructor/textMentionName/README.md) , [`textDiff`](../../constructor/textDiff/README.md) , [`textButton`](../../constructor/textButton/README.md) , [`textTonAddress`](../../constructor/textTonAddress/README.md)

## Related

[`textAnchor`](../../constructor/textAnchor/README.md) , [`textBold`](../../constructor/textBold/README.md) , [`textButton`](../../constructor/textButton/README.md) , [`textCashtag`](../../constructor/textCashtag/README.md) , [`textConcat`](../../constructor/textConcat/README.md) , [`textDiff`](../../constructor/textDiff/README.md) , [`textEmail`](../../constructor/textEmail/README.md) , [`textEmpty`](../../constructor/textEmpty/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Added
