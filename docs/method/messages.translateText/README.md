[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / translateText

# messages.translateText

Translate a given text

```tl
messages.translateText#a5eec345 flags:# peer:flags.0?InputPeer id:flags.0?Vector<int> text:flags.1?Vector<TextWithEntities> to_lang:string tone:flags.2?string = messages.TranslatedText;
```

* ID : `#a5eec345`
* Schema : API , Layer 233
* Added : [Layer 138](../../layer/138/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.translateText/](https://tl.liveproto.dev/method/messages.translateText/)
* Telegram docs : [core.telegram.org/method/messages.translateText](https://core.telegram.org/method/messages.translateText)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.0` | If the text is a chat message, the peer ID |
| `id` | `Vector<int>` | Optional `flags.0` | A list of message IDs to translate |
| `text` | `Vector<`[`TextWithEntities`](../../type/TextWithEntities/README.md)`>` | Optional `flags.1` | A list of styled messages to translate |
| `to_lang` | `string` | Required | Two-letter ISO 639-1 language code of the language to which the message is translated |
| `tone` | `string` | Optional `flags.2` | If set, rephrases the translation using the specified AI composer tone (pass the tone identifier) |

## Result

[`messages.TranslatedText`](../../type/messages.TranslatedText/README.md)

Constructors that can be returned : [`messages.translateResult`](../../constructor/messages.translateResult/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `INPUT_TEXT_EMPTY` | The specified text is empty |
| 400 | `INPUT_TEXT_TOO_LONG` | The specified text is too long |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `TO_LANG_INVALID` | The specified destination language is invalid |
| 500 | `TRANSLATE_REQ_FAILED` | Translation failed, please try again later |
| 400 | `TRANSLATE_REQ_QUOTA_EXCEEDED` | Translation is currently unavailable due to a temporary server-side lack of resources |
| 406 | `TRANSLATIONS_DISABLED` | Translations are unavailable, a detailed and localized description for the error will be emitted via an [updateServiceNotification](../../constructor/updateServiceNotification/README.md) as specified here |
| 500 | `TRANSLATION_TIMEOUT` | A timeout occurred while translating the specified text |

## Related

[`messages.summarizeText`](../../method/messages.summarizeText/README.md) , [`messages.translateRichMessage`](../../method/messages.translateRichMessage/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 152](../../layer/152/README.md) : Changed
* [Layer 138](../../layer/138/README.md) : Added
