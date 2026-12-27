[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MessagesFilter

# MessagesFilter

Object describes message filter

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MessagesFilter/](https://tl.liveproto.dev/type/MessagesFilter/)
* Telegram docs : [core.telegram.org/type/MessagesFilter](https://core.telegram.org/type/MessagesFilter)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputMessagesFilterEmpty`](../../constructor/inputMessagesFilterEmpty/README.md) | `#57e2f66c` | Filter is absent |
| [`inputMessagesFilterPhotos`](../../constructor/inputMessagesFilterPhotos/README.md) | `#9609a51c` | Filter for messages containing photos |
| [`inputMessagesFilterVideo`](../../constructor/inputMessagesFilterVideo/README.md) | `#9fc00e65` | Filter for messages containing videos |
| [`inputMessagesFilterPhotoVideo`](../../constructor/inputMessagesFilterPhotoVideo/README.md) | `#56e9f0e4` | Filter for messages containing photos or videos |
| [`inputMessagesFilterDocument`](../../constructor/inputMessagesFilterDocument/README.md) | `#9eddf188` | Filter for messages containing documents |
| [`inputMessagesFilterUrl`](../../constructor/inputMessagesFilterUrl/README.md) | `#7ef0dd87` | Return only messages containing URLs |
| [`inputMessagesFilterGif`](../../constructor/inputMessagesFilterGif/README.md) | `#ffc86587` | Return only messages containing gifs |
| [`inputMessagesFilterVoice`](../../constructor/inputMessagesFilterVoice/README.md) | `#50f5c392` | Return only messages containing voice notes |
| [`inputMessagesFilterMusic`](../../constructor/inputMessagesFilterMusic/README.md) | `#3751b49e` | Return only messages containing audio files |
| [`inputMessagesFilterChatPhotos`](../../constructor/inputMessagesFilterChatPhotos/README.md) | `#3a20ecb8` | Return only chat photo changes |
| [`inputMessagesFilterPhoneCalls`](../../constructor/inputMessagesFilterPhoneCalls/README.md) | `#80c99768` | Return only phone calls |
| [`inputMessagesFilterRoundVoice`](../../constructor/inputMessagesFilterRoundVoice/README.md) | `#7a7c17a4` | Return only round videos and voice notes |
| [`inputMessagesFilterRoundVideo`](../../constructor/inputMessagesFilterRoundVideo/README.md) | `#b549da53` | Return only round videos |
| [`inputMessagesFilterMyMentions`](../../constructor/inputMessagesFilterMyMentions/README.md) | `#c1f8e69a` | Return only messages where the current user was mentioned |
| [`inputMessagesFilterGeo`](../../constructor/inputMessagesFilterGeo/README.md) | `#e7026d0d` | Return only messages containing geolocations |
| [`inputMessagesFilterContacts`](../../constructor/inputMessagesFilterContacts/README.md) | `#e062db83` | Return only messages containing contacts |
| [`inputMessagesFilterPinned`](../../constructor/inputMessagesFilterPinned/README.md) | `#1bb00451` | Fetch only pinned messages |
| [`inputMessagesFilterPoll`](../../constructor/inputMessagesFilterPoll/README.md) | `#fa2bc90a` | Filter for poll messages, see searching for polls |

## Signature

```tl
inputMessagesFilterEmpty#57e2f66c = MessagesFilter;
inputMessagesFilterPhotos#9609a51c = MessagesFilter;
inputMessagesFilterVideo#9fc00e65 = MessagesFilter;
inputMessagesFilterPhotoVideo#56e9f0e4 = MessagesFilter;
inputMessagesFilterDocument#9eddf188 = MessagesFilter;
inputMessagesFilterUrl#7ef0dd87 = MessagesFilter;
inputMessagesFilterGif#ffc86587 = MessagesFilter;
inputMessagesFilterVoice#50f5c392 = MessagesFilter;
inputMessagesFilterMusic#3751b49e = MessagesFilter;
inputMessagesFilterChatPhotos#3a20ecb8 = MessagesFilter;
inputMessagesFilterPhoneCalls#80c99768 flags:# missed:flags.0?true = MessagesFilter;
inputMessagesFilterRoundVoice#7a7c17a4 = MessagesFilter;
inputMessagesFilterRoundVideo#b549da53 = MessagesFilter;
inputMessagesFilterMyMentions#c1f8e69a = MessagesFilter;
inputMessagesFilterGeo#e7026d0d = MessagesFilter;
inputMessagesFilterContacts#e062db83 = MessagesFilter;
inputMessagesFilterPinned#1bb00451 = MessagesFilter;
inputMessagesFilterPoll#fa2bc90a = MessagesFilter;
```

## Used by

### Accepted by 6

[`messages.getSearchCounters`](../../method/messages.getSearchCounters/README.md) , [`messages.getSearchResultsCalendar`](../../method/messages.getSearchResultsCalendar/README.md) , [`messages.getSearchResultsPositions`](../../method/messages.getSearchResultsPositions/README.md) , [`messages.search`](../../method/messages.search/README.md) , [`messages.searchGlobal`](../../method/messages.searchGlobal/README.md) , [`messages.searchSentMedia`](../../method/messages.searchSentMedia/README.md)

### Contained in 1

[`messages.searchCounter`](../../constructor/messages.searchCounter/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
