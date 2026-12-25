using UnityEngine;

public class SkeletonAI : MonoBehaviour
{
    public float moveSpeed = 2f;
    public float detectionRange = 5f;
    public int maxHealth = 3;
    public int attackDamage = 1;
    public float attackCooldown = 1f;
    public float attackRange = 0.8f;

    // Roaming
    public float roamSpeed = 1f;
    public float roamTime = 2f;

    private int currentHealth;
    private Transform player;
    private Rigidbody2D rb;
    private float attackTimer = 0f;

    private float roamTimer = 0f;
    private float roamDirection = 1f;

    void Start()
    {
        rb = GetComponent<Rigidbody2D>();
        currentHealth = maxHealth;
        player = GameObject.FindWithTag("Player")?.transform;
        roamTimer = roamTime;
    }

    void Update()
    {
        attackTimer -= Time.deltaTime;

        if (player == null)
        {
            Roam();
            return;
        }

        float distance = Vector2.Distance(transform.position, player.position);

        if (distance < attackRange)
        {
            rb.linearVelocity = new Vector2(0, rb.linearVelocity.y);

            if (attackTimer <= 0f)
            {
                AttackPlayer();
                attackTimer = attackCooldown;
            }
        }
        else if (distance < detectionRange)
        {
            ChasePlayer();
        }
        else
        {
            Roam();
        }
    }

    void ChasePlayer()
    {
        Vector2 direction = (player.position - transform.position).normalized;
        rb.linearVelocity = new Vector2(direction.x * moveSpeed, rb.linearVelocity.y);
        FlipTo(direction.x);
    }

    void Roam()
    {
        roamTimer -= Time.deltaTime;

        if (roamTimer <= 0f)
        {
            roamDirection *= -1f;
            roamTimer = roamTime;
        }

        rb.linearVelocity = new Vector2(roamDirection * roamSpeed, rb.linearVelocity.y);
        FlipTo(roamDirection);
    }

    void FlipTo(float directionX)
    {
        if (directionX > 0)
            transform.localScale = new Vector3(1, 1, 1);
        else if (directionX < 0)
            transform.localScale = new Vector3(-1, 1, 1);
    }

    void AttackPlayer(){
    if (player == null) return;
    PlayerHealth ph = player.GetComponent<PlayerHealth>();
    if (ph != null)
        ph.TakeDamage(attackDamage);
}

    public void TakeDamage(int damage)
    {
        currentHealth -= damage;
        Debug.Log("Skeleton HP: " + currentHealth);

        if (currentHealth <= 0)
        {
            GameManager.Instance.EnemyKilled();
            Destroy(gameObject);
        }
    }
}