[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputMessagesFilterPhoneCalls

# inputMessagesFilterPhoneCalls

Return only phone calls

```tl
inputMessagesFilterPhoneCalls#80c99768 flags:# missed:flags.0?true = MessagesFilter;
```

* ID : `#80c99768`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputMessagesFilterPhoneCalls/](https://tl.liveproto.dev/constructor/inputMessagesFilterPhoneCalls/)
* Telegram docs : [core.telegram.org/constructor/inputMessagesFilterPhoneCalls](https://core.telegram.org/constructor/inputMessagesFilterPhoneCalls)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `missed` | `true` | Flag `flags.0` | Return only missed phone calls |

## Type

[`MessagesFilter`](../../type/MessagesFilter/README.md)

Other constructors of this type : [`inputMessagesFilterEmpty`](../../constructor/inputMessagesFilterEmpty/README.md) , [`inputMessagesFilterPhotos`](../../constructor/inputMessagesFilterPhotos/README.md) , [`inputMessagesFilterVideo`](../../constructor/inputMessagesFilterVideo/README.md) , [`inputMessagesFilterPhotoVideo`](../../constructor/inputMessagesFilterPhotoVideo/README.md) , [`inputMessagesFilterDocument`](../../constructor/inputMessagesFilterDocument/README.md) , [`inputMessagesFilterUrl`](../../constructor/inputMessagesFilterUrl/README.md) , [`inputMessagesFilterGif`](../../constructor/inputMessagesFilterGif/README.md) , [`inputMessagesFilterVoice`](../../constructor/inputMessagesFilterVoice/README.md) , [`inputMessagesFilterMusic`](../../constructor/inputMessagesFilterMusic/README.md) , [`inputMessagesFilterChatPhotos`](../../constructor/inputMessagesFilterChatPhotos/README.md) , [`inputMessagesFilterRoundVoice`](../../constructor/inputMessagesFilterRoundVoice/README.md) , [`inputMessagesFilterRoundVideo`](../../constructor/inputMessagesFilterRoundVideo/README.md) , [`inputMessagesFilterMyMentions`](../../constructor/inputMessagesFilterMyMentions/README.md) , [`inputMessagesFilterGeo`](../../constructor/inputMessagesFilterGeo/README.md) , [`inputMessagesFilterContacts`](../../constructor/inputMessagesFilterContacts/README.md) , [`inputMessagesFilterPinned`](../../constructor/inputMessagesFilterPinned/README.md) , [`inputMessagesFilterPoll`](../../constructor/inputMessagesFilterPoll/README.md)

## Related

[`inputPhoneCall`](../../constructor/inputPhoneCall/README.md) , [`inputMessagesFilterContacts`](../../constructor/inputMessagesFilterContacts/README.md) , [`inputMessagesFilterDocument`](../../constructor/inputMessagesFilterDocument/README.md) , [`inputMessagesFilterEmpty`](../../constructor/inputMessagesFilterEmpty/README.md) , [`inputMessagesFilterGeo`](../../constructor/inputMessagesFilterGeo/README.md) , [`inputMessagesFilterGif`](../../constructor/inputMessagesFilterGif/README.md) , [`inputMessagesFilterMusic`](../../constructor/inputMessagesFilterMusic/README.md) , [`inputMessagesFilterPhotos`](../../constructor/inputMessagesFilterPhotos/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
* [Layer 62](../../layer/62/README.md) : Added
