[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / summarizeText

# messages.summarizeText

Summarize the contents of a message with AI, see here for more info

```tl
messages.summarizeText#abbbd346 flags:# peer:InputPeer id:int to_lang:flags.0?string tone:flags.2?string = TextWithEntities;
```

* ID : `#abbbd346`
* Schema : API , Layer 233
* Added : [Layer 221](../../layer/221/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.summarizeText/](https://tl.liveproto.dev/method/messages.summarizeText/)
* Telegram docs : [core.telegram.org/method/messages.summarizeText](https://core.telegram.org/method/messages.summarizeText)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer where the message is located |
| `id` | `int` | Required | Message ID |
| `to_lang` | `string` | Optional `flags.0` | If set, generates the summary in the specified target language (two-letter ISO 639-1 language code) instead of the message's language |
| `tone` | `string` | Optional `flags.2` | If set, rephrases the summary using the specified AI composer tone (pass the tone identifier) |

## Result

[`TextWithEntities`](../../type/TextWithEntities/README.md)

Constructors that can be returned : [`textWithEntities`](../../constructor/textWithEntities/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `INPUT_TEXT_TOO_LONG` | The specified text is too long |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.translateText`](../../method/messages.translateText/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 221](../../layer/221/README.md) : Added
