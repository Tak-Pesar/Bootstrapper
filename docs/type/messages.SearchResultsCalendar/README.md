[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / SearchResultsCalendar

# messages.SearchResultsCalendar

Information about found messages sent on a specific day

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.SearchResultsCalendar/](https://tl.liveproto.dev/type/messages.SearchResultsCalendar/)
* Telegram docs : [core.telegram.org/type/messages.SearchResultsCalendar](https://core.telegram.org/type/messages.SearchResultsCalendar)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.searchResultsCalendar`](../../constructor/messages.searchResultsCalendar/README.md) | `#147ee23c` | Information about found messages sent on a specific day |

## Signature

```tl
messages.searchResultsCalendar#147ee23c flags:# inexact:flags.0?true count:int min_date:int min_msg_id:int offset_id_offset:flags.1?int periods:Vector<SearchResultsCalendarPeriod> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.SearchResultsCalendar;
```

## Used by

### Returned by 1

[`messages.getSearchResultsCalendar`](../../method/messages.getSearchResultsCalendar/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Added
