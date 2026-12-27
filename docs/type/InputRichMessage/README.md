[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputRichMessage

# InputRichMessage

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputRichMessage/](https://tl.liveproto.dev/type/InputRichMessage/)
* Telegram docs : [core.telegram.org/type/InputRichMessage](https://core.telegram.org/type/InputRichMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputRichMessage`](../../constructor/inputRichMessage/README.md) | `#e4c449fc` |  |
| [`inputRichMessageHTML`](../../constructor/inputRichMessageHTML/README.md) | `#dacb836a` |  |
| [`inputRichMessageMarkdown`](../../constructor/inputRichMessageMarkdown/README.md) | `#004b572c` |  |

## Signature

```tl
inputRichMessage#e4c449fc flags:# rtl:flags.0?true noautolink:flags.1?true blocks:Vector<PageBlock> photos:flags.2?Vector<InputPhoto> documents:flags.3?Vector<InputDocument> users:flags.4?Vector<InputUser> = InputRichMessage;
inputRichMessageHTML#dacb836a flags:# rtl:flags.0?true noautolink:flags.1?true html:string files:flags.2?Vector<InputRichFile> = InputRichMessage;
inputRichMessageMarkdown#4b572c flags:# rtl:flags.0?true noautolink:flags.1?true markdown:string files:flags.2?Vector<InputRichFile> = InputRichMessage;
```

## Used by

### Accepted by 8

[`ephemeral.editMessage`](../../method/ephemeral.editMessage/README.md) , [`ephemeral.sendMessage`](../../method/ephemeral.sendMessage/README.md) , [`messages.composeRichMessageWithAI`](../../method/messages.composeRichMessageWithAI/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.saveDraft`](../../method/messages.saveDraft/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.translateRichMessage`](../../method/messages.translateRichMessage/README.md)

### Contained in 2

[`inputBotInlineMessageRichMessage`](../../constructor/inputBotInlineMessageRichMessage/README.md) , [`inputSendMessageRichMessageDraftAction`](../../constructor/inputSendMessageRichMessageDraftAction/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Added
