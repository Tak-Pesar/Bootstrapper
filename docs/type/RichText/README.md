[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / RichText

# RichText

Rich text

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/RichText/](https://tl.liveproto.dev/type/RichText/)
* Telegram docs : [core.telegram.org/type/RichText](https://core.telegram.org/type/RichText)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`textEmpty`](../../constructor/textEmpty/README.md) | `#dc3d824f` | Empty rich text element |
| [`textPlain`](../../constructor/textPlain/README.md) | `#744694e0` | Plain text |
| [`textBold`](../../constructor/textBold/README.md) | `#6724abc4` | Bold text |
| [`textItalic`](../../constructor/textItalic/README.md) | `#d912a59c` | Italic text |
| [`textUnderline`](../../constructor/textUnderline/README.md) | `#c12622c4` | Underlined text |
| [`textStrike`](../../constructor/textStrike/README.md) | `#9bf8bb95` | Strikethrough text |
| [`textFixed`](../../constructor/textFixed/README.md) | `#6c3f19b9` | fixed-width rich text |
| [`textUrl`](../../constructor/textUrl/README.md) | `#3c2884c1` | Link |
| [`textEmail`](../../constructor/textEmail/README.md) | `#de5a0dd6` | Rich text email link |
| [`textConcat`](../../constructor/textConcat/README.md) | `#7e6260d7` | Concatenation of rich texts |
| [`textSubscript`](../../constructor/textSubscript/README.md) | `#ed6a8504` | Subscript text |
| [`textSuperscript`](../../constructor/textSuperscript/README.md) | `#c7fb5e01` | Superscript text |
| [`textMarked`](../../constructor/textMarked/README.md) | `#034b8621` | Highlighted text |
| [`textPhone`](../../constructor/textPhone/README.md) | `#1ccb966a` | Rich text linked to a phone number |
| [`textImage`](../../constructor/textImage/README.md) | `#081ccf4f` | Inline image |
| [`textAnchor`](../../constructor/textAnchor/README.md) | `#35553762` | Text linking to another section of the page |
| [`textMath`](../../constructor/textMath/README.md) | `#9d2eac97` |  |
| [`textCustomEmoji`](../../constructor/textCustomEmoji/README.md) | `#a26156c0` |  |
| [`textSpoiler`](../../constructor/textSpoiler/README.md) | `#4c2a5d62` |  |
| [`textMention`](../../constructor/textMention/README.md) | `#cd24cf44` |  |
| [`textHashtag`](../../constructor/textHashtag/README.md) | `#519524ea` |  |
| [`textBotCommand`](../../constructor/textBotCommand/README.md) | `#02ff29d3` |  |
| [`textCashtag`](../../constructor/textCashtag/README.md) | `#7b9e1801` |  |
| [`textAutoUrl`](../../constructor/textAutoUrl/README.md) | `#ac6a83aa` |  |
| [`textAutoEmail`](../../constructor/textAutoEmail/README.md) | `#c556a45d` |  |
| [`textAutoPhone`](../../constructor/textAutoPhone/README.md) | `#24c26789` |  |
| [`textBankCard`](../../constructor/textBankCard/README.md) | `#b956812d` |  |
| [`textMentionName`](../../constructor/textMentionName/README.md) | `#01a9fbfc` |  |
| [`textDate`](../../constructor/textDate/README.md) | `#a5b45e2b` |  |
| [`textDiff`](../../constructor/textDiff/README.md) | `#9686cb50` |  |
| [`textButton`](../../constructor/textButton/README.md) | `#afc79cd6` |  |
| [`textTonAddress`](../../constructor/textTonAddress/README.md) | `#3cd2a36a` |  |

## Signature

```tl
textEmpty#dc3d824f = RichText;
textPlain#744694e0 text:string = RichText;
textBold#6724abc4 text:RichText = RichText;
textItalic#d912a59c text:RichText = RichText;
textUnderline#c12622c4 text:RichText = RichText;
textStrike#9bf8bb95 text:RichText = RichText;
textFixed#6c3f19b9 text:RichText = RichText;
textUrl#3c2884c1 text:RichText url:string webpage_id:long = RichText;
textEmail#de5a0dd6 text:RichText email:string = RichText;
textConcat#7e6260d7 texts:Vector<RichText> = RichText;
textSubscript#ed6a8504 text:RichText = RichText;
textSuperscript#c7fb5e01 text:RichText = RichText;
textMarked#34b8621 text:RichText = RichText;
textPhone#1ccb966a text:RichText phone:string = RichText;
textImage#81ccf4f document_id:long w:int h:int = RichText;
textAnchor#35553762 text:RichText name:string = RichText;
textMath#9d2eac97 source:string = RichText;
textCustomEmoji#a26156c0 document_id:long alt:string = RichText;
textSpoiler#4c2a5d62 text:RichText = RichText;
textMention#cd24cf44 text:RichText = RichText;
textHashtag#519524ea text:RichText = RichText;
textBotCommand#2ff29d3 text:RichText = RichText;
textCashtag#7b9e1801 text:RichText = RichText;
textAutoUrl#ac6a83aa text:RichText = RichText;
textAutoEmail#c556a45d text:RichText = RichText;
textAutoPhone#24c26789 text:RichText = RichText;
textBankCard#b956812d text:RichText = RichText;
textMentionName#1a9fbfc text:RichText user_id:long = RichText;
textDate#a5b45e2b flags:# relative:flags.0?true short_time:flags.1?true long_time:flags.2?true short_date:flags.3?true long_date:flags.4?true day_of_week:flags.5?true text:RichText date:int = RichText;
textDiff#9686cb50 text:RichText old_text:RichText = RichText;
textButton#afc79cd6 flags:# text:RichText type:InlineButtonType style:flags.0?RichButtonStyle = RichText;
textTonAddress#3cd2a36a text:RichText = RichText;
```

## Used by

### Contained in 56

[`inputReplyToMessage`](../../constructor/inputReplyToMessage/README.md) , [`messageReplyHeader`](../../constructor/messageReplyHeader/README.md) , [`pageBlockAuthorDate`](../../constructor/pageBlockAuthorDate/README.md) , [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md) , [`pageBlockBlockquoteBlocks`](../../constructor/pageBlockBlockquoteBlocks/README.md) , [`pageBlockDetails`](../../constructor/pageBlockDetails/README.md) , [`pageBlockFooter`](../../constructor/pageBlockFooter/README.md) , [`pageBlockHeader`](../../constructor/pageBlockHeader/README.md) , [`pageBlockHeading1`](../../constructor/pageBlockHeading1/README.md) , [`pageBlockHeading2`](../../constructor/pageBlockHeading2/README.md) , [`pageBlockHeading3`](../../constructor/pageBlockHeading3/README.md) , [`pageBlockHeading4`](../../constructor/pageBlockHeading4/README.md) , [`pageBlockHeading5`](../../constructor/pageBlockHeading5/README.md) , [`pageBlockHeading6`](../../constructor/pageBlockHeading6/README.md) , [`pageBlockKicker`](../../constructor/pageBlockKicker/README.md) , [`pageBlockParagraph`](../../constructor/pageBlockParagraph/README.md) , [`pageBlockPreformatted`](../../constructor/pageBlockPreformatted/README.md) , [`pageBlockPullquote`](../../constructor/pageBlockPullquote/README.md) , [`pageBlockRelatedArticles`](../../constructor/pageBlockRelatedArticles/README.md) , [`pageBlockSubheader`](../../constructor/pageBlockSubheader/README.md) , [`pageBlockSubtitle`](../../constructor/pageBlockSubtitle/README.md) , [`pageBlockTable`](../../constructor/pageBlockTable/README.md) , [`pageBlockThinking`](../../constructor/pageBlockThinking/README.md) , [`pageBlockTitle`](../../constructor/pageBlockTitle/README.md) , [`pageButton`](../../constructor/pageButton/README.md) , [`pageCaption`](../../constructor/pageCaption/README.md) , [`pageListItemText`](../../constructor/pageListItemText/README.md) , [`pageListOrderedItemText`](../../constructor/pageListOrderedItemText/README.md) , [`pageTableCell`](../../constructor/pageTableCell/README.md) , [`textAnchor`](../../constructor/textAnchor/README.md) , [`textAutoEmail`](../../constructor/textAutoEmail/README.md) , [`textAutoPhone`](../../constructor/textAutoPhone/README.md) , [`textAutoUrl`](../../constructor/textAutoUrl/README.md) , [`textBankCard`](../../constructor/textBankCard/README.md) , [`textBold`](../../constructor/textBold/README.md) , [`textBotCommand`](../../constructor/textBotCommand/README.md) , [`textButton`](../../constructor/textButton/README.md) , [`textCashtag`](../../constructor/textCashtag/README.md) , [`textConcat`](../../constructor/textConcat/README.md) , [`textDate`](../../constructor/textDate/README.md) , [`textDiff`](../../constructor/textDiff/README.md) , [`textEmail`](../../constructor/textEmail/README.md) , [`textFixed`](../../constructor/textFixed/README.md) , [`textHashtag`](../../constructor/textHashtag/README.md) , [`textItalic`](../../constructor/textItalic/README.md) , [`textMarked`](../../constructor/textMarked/README.md) , [`textMention`](../../constructor/textMention/README.md) , [`textMentionName`](../../constructor/textMentionName/README.md) , [`textPhone`](../../constructor/textPhone/README.md) , [`textSpoiler`](../../constructor/textSpoiler/README.md) , [`textStrike`](../../constructor/textStrike/README.md) , [`textSubscript`](../../constructor/textSubscript/README.md) , [`textSuperscript`](../../constructor/textSuperscript/README.md) , [`textTonAddress`](../../constructor/textTonAddress/README.md) , [`textUnderline`](../../constructor/textUnderline/README.md) , [`textUrl`](../../constructor/textUrl/README.md)

## Layer history

* [Layer 59](../../layer/59/README.md) : Added
