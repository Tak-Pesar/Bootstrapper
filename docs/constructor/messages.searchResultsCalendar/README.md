[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / searchResultsCalendar

# messages.searchResultsCalendar

Information about found messages sent on a specific day

```tl
messages.searchResultsCalendar#147ee23c flags:# inexact:flags.0?true count:int min_date:int min_msg_id:int offset_id_offset:flags.1?int periods:Vector<SearchResultsCalendarPeriod> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.SearchResultsCalendar;
```

* ID : `#147ee23c`
* Schema : API , Layer 233
* Added : [Layer 134](../../layer/134/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.searchResultsCalendar/](https://tl.liveproto.dev/constructor/messages.searchResultsCalendar/)
* Telegram docs : [core.telegram.org/constructor/messages.searchResultsCalendar](https://core.telegram.org/constructor/messages.searchResultsCalendar)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `inexact` | `true` | Flag `flags.0` | If set, indicates that the results may be inexact |
| `count` | `int` | Required | Total number of results matching query |
| `min_date` | `int` | Required | Starting timestamp of attached messages |
| `min_msg_id` | `int` | Required | Ending timestamp of attached messages |
| `offset_id_offset` | `int` | Optional `flags.1` | Indicates the absolute position of messages\[0\] within the total result set with count count. This is useful, for example, if we need to display a progress/total counter (like photo 134 of 200, for all media in a chat, we could simply use photo ${offset\_id\_offset} of ${count} |
| `periods` | `Vector<`[`SearchResultsCalendarPeriod`](../../type/SearchResultsCalendarPeriod/README.md)`>` | Required | Used to split the messages by days: multiple [SearchResultsCalendarPeriod](../../type/SearchResultsCalendarPeriod/README.md) constructors are returned, each containing information about the first, last and total number of messages matching the filter that were sent on a specific day. This information can be easily used to split the returned messages by day |
| `messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | Messages |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`messages.SearchResultsCalendar`](../../type/messages.SearchResultsCalendar/README.md)

## Related

[`messages.searchResultsPositions`](../../constructor/messages.searchResultsPositions/README.md) , [`messages.botResults`](../../constructor/messages.botResults/README.md) , [`messages.translateResult`](../../constructor/messages.translateResult/README.md) , [`messages.chatInviteJoinResultOk`](../../constructor/messages.chatInviteJoinResultOk/README.md) , [`messages.stickerSetInstallResultArchive`](../../constructor/messages.stickerSetInstallResultArchive/README.md) , [`messages.stickerSetInstallResultSuccess`](../../constructor/messages.stickerSetInstallResultSuccess/README.md) , [`messages.chatInviteJoinResultWebView`](../../constructor/messages.chatInviteJoinResultWebView/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Added
