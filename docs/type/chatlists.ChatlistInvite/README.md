[Overview](../../README.md) / [Types](../../types.md) / [chatlists](../../types.md#chatlists) / ChatlistInvite

# chatlists.ChatlistInvite

Info about a chat folder deep link

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/chatlists.ChatlistInvite/](https://tl.liveproto.dev/type/chatlists.ChatlistInvite/)
* Telegram docs : [core.telegram.org/type/chatlists.ChatlistInvite](https://core.telegram.org/type/chatlists.ChatlistInvite)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`chatlists.chatlistInviteAlready`](../../constructor/chatlists.chatlistInviteAlready/README.md) | `#fa87f659` | Updated info about a chat folder deep link we already imported |
| [`chatlists.chatlistInvite`](../../constructor/chatlists.chatlistInvite/README.md) | `#f10ece2f` | Info about a chat folder deep link |

## Signature

```tl
chatlists.chatlistInviteAlready#fa87f659 filter_id:int missing_peers:Vector<Peer> already_peers:Vector<Peer> chats:Vector<Chat> users:Vector<User> = chatlists.ChatlistInvite;
chatlists.chatlistInvite#f10ece2f flags:# title_noanimate:flags.1?true title:TextWithEntities emoticon:flags.0?string peers:Vector<Peer> chats:Vector<Chat> users:Vector<User> = chatlists.ChatlistInvite;
```

## Used by

### Returned by 1

[`chatlists.checkChatlistInvite`](../../method/chatlists.checkChatlistInvite/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
