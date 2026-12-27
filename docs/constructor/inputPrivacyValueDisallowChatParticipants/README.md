[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPrivacyValueDisallowChatParticipants

# inputPrivacyValueDisallowChatParticipants

Disallow only participants of certain chats

```tl
inputPrivacyValueDisallowChatParticipants#e94f0f86 chats:Vector<long> = InputPrivacyRule;
```

* ID : `#e94f0f86`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPrivacyValueDisallowChatParticipants/](https://tl.liveproto.dev/constructor/inputPrivacyValueDisallowChatParticipants/)
* Telegram docs : [core.telegram.org/constructor/inputPrivacyValueDisallowChatParticipants](https://core.telegram.org/constructor/inputPrivacyValueDisallowChatParticipants)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chats` | `Vector<long>` | Required | Disallowed chat IDs (either a chat or a supergroup ID, verbatim the way it is received in the constructor (i.e. unlike with bot API IDs, here group and supergroup IDs should be treated in the same way)) |

## Type

[`InputPrivacyRule`](../../type/InputPrivacyRule/README.md)

Other constructors of this type : [`inputPrivacyValueAllowContacts`](../../constructor/inputPrivacyValueAllowContacts/README.md) , [`inputPrivacyValueAllowAll`](../../constructor/inputPrivacyValueAllowAll/README.md) , [`inputPrivacyValueAllowUsers`](../../constructor/inputPrivacyValueAllowUsers/README.md) , [`inputPrivacyValueDisallowContacts`](../../constructor/inputPrivacyValueDisallowContacts/README.md) , [`inputPrivacyValueDisallowAll`](../../constructor/inputPrivacyValueDisallowAll/README.md) , [`inputPrivacyValueDisallowUsers`](../../constructor/inputPrivacyValueDisallowUsers/README.md) , [`inputPrivacyValueAllowChatParticipants`](../../constructor/inputPrivacyValueAllowChatParticipants/README.md) , [`inputPrivacyValueAllowCloseFriends`](../../constructor/inputPrivacyValueAllowCloseFriends/README.md) , [`inputPrivacyValueAllowPremium`](../../constructor/inputPrivacyValueAllowPremium/README.md) , [`inputPrivacyValueAllowBots`](../../constructor/inputPrivacyValueAllowBots/README.md) , [`inputPrivacyValueDisallowBots`](../../constructor/inputPrivacyValueDisallowBots/README.md)

## Related

[`privacyValueDisallowChatParticipants`](../../constructor/privacyValueDisallowChatParticipants/README.md) , [`inputPrivacyValueAllowChatParticipants`](../../constructor/inputPrivacyValueAllowChatParticipants/README.md) , [`inputPrivacyValueDisallowAll`](../../constructor/inputPrivacyValueDisallowAll/README.md) , [`inputPrivacyValueDisallowBots`](../../constructor/inputPrivacyValueDisallowBots/README.md) , [`inputPrivacyValueDisallowContacts`](../../constructor/inputPrivacyValueDisallowContacts/README.md) , [`inputPrivacyValueDisallowUsers`](../../constructor/inputPrivacyValueDisallowUsers/README.md) , [`privacyValueAllowChatParticipants`](../../constructor/privacyValueAllowChatParticipants/README.md) , [`privacyValueDisallowAll`](../../constructor/privacyValueDisallowAll/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Added
