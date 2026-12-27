[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChatInvite

# ChatInvite

Chat invite

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChatInvite/](https://tl.liveproto.dev/type/ChatInvite/)
* Telegram docs : [core.telegram.org/type/ChatInvite](https://core.telegram.org/type/ChatInvite)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`chatInviteAlready`](../../constructor/chatInviteAlready/README.md) | `#5a686d7c` | The user has already joined this chat |
| [`chatInvite`](../../constructor/chatInvite/README.md) | `#5c9d3702` | Chat invite info |
| [`chatInvitePeek`](../../constructor/chatInvitePeek/README.md) | `#61695cb0` | A chat invitation that also allows peeking into the group to read messages without joining it |

## Signature

```tl
chatInviteAlready#5a686d7c chat:Chat = ChatInvite;
chatInvite#5c9d3702 flags:# channel:flags.0?true broadcast:flags.1?true public:flags.2?true megagroup:flags.3?true request_needed:flags.6?true verified:flags.7?true scam:flags.8?true fake:flags.9?true can_refulfill_subscription:flags.11?true title:string about:flags.5?string photo:Photo participants_count:int participants:flags.4?Vector<User> color:int subscription_pricing:flags.10?StarsSubscriptionPricing subscription_form_id:flags.12?long bot_verification:flags.13?BotVerification = ChatInvite;
chatInvitePeek#61695cb0 chat:Chat expires:int = ChatInvite;
```

## Used by

### Returned by 1

[`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md)

### Contained in 1

[`recentMeUrlChatInvite`](../../constructor/recentMeUrlChatInvite/README.md)

## Layer history

* [Layer 28](../../layer/28/README.md) : Added
