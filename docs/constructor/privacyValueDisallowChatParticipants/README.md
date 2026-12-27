[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / privacyValueDisallowChatParticipants

# privacyValueDisallowChatParticipants

Disallow only participants of certain chats

```tl
privacyValueDisallowChatParticipants#41c87565 chats:Vector<long> = PrivacyRule;
```

* ID : `#41c87565`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/privacyValueDisallowChatParticipants/](https://tl.liveproto.dev/constructor/privacyValueDisallowChatParticipants/)
* Telegram docs : [core.telegram.org/constructor/privacyValueDisallowChatParticipants](https://core.telegram.org/constructor/privacyValueDisallowChatParticipants)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chats` | `Vector<long>` | Required | Disallowed chats IDs (either a chat or a supergroup ID, verbatim the way it is received in the constructor (i.e. unlike with bot API IDs, here group and supergroup IDs should be treated in the same way)) |

## Type

[`PrivacyRule`](../../type/PrivacyRule/README.md)

Other constructors of this type : [`privacyValueAllowContacts`](../../constructor/privacyValueAllowContacts/README.md) , [`privacyValueAllowAll`](../../constructor/privacyValueAllowAll/README.md) , [`privacyValueAllowUsers`](../../constructor/privacyValueAllowUsers/README.md) , [`privacyValueDisallowContacts`](../../constructor/privacyValueDisallowContacts/README.md) , [`privacyValueDisallowAll`](../../constructor/privacyValueDisallowAll/README.md) , [`privacyValueDisallowUsers`](../../constructor/privacyValueDisallowUsers/README.md) , [`privacyValueAllowChatParticipants`](../../constructor/privacyValueAllowChatParticipants/README.md) , [`privacyValueAllowCloseFriends`](../../constructor/privacyValueAllowCloseFriends/README.md) , [`privacyValueAllowPremium`](../../constructor/privacyValueAllowPremium/README.md) , [`privacyValueAllowBots`](../../constructor/privacyValueAllowBots/README.md) , [`privacyValueDisallowBots`](../../constructor/privacyValueDisallowBots/README.md)

## Related

[`inputPrivacyValueDisallowChatParticipants`](../../constructor/inputPrivacyValueDisallowChatParticipants/README.md) , [`privacyValueAllowChatParticipants`](../../constructor/privacyValueAllowChatParticipants/README.md) , [`inputPrivacyValueAllowChatParticipants`](../../constructor/inputPrivacyValueAllowChatParticipants/README.md) , [`privacyValueDisallowAll`](../../constructor/privacyValueDisallowAll/README.md) , [`privacyValueDisallowBots`](../../constructor/privacyValueDisallowBots/README.md) , [`privacyValueDisallowContacts`](../../constructor/privacyValueDisallowContacts/README.md) , [`privacyValueDisallowUsers`](../../constructor/privacyValueDisallowUsers/README.md) , [`inputPrivacyValueDisallowAll`](../../constructor/inputPrivacyValueDisallowAll/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Added
